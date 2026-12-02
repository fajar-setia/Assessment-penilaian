import './bootstrap';

const ARABIC_WORD_SPLIT = /\s+/u;

window.formatDuration = (seconds) => {
    const safe = Math.max(0, Number(seconds) || 0);
    const minutes = Math.floor(safe / 60);
    const remaining = safe % 60;

    return `${String(minutes).padStart(2, '0')}:${String(remaining).padStart(2, '0')}`;
};

window.kalamRecorder = ({ duration = 120, isExam = false }) => ({
    state: 'idle',
    secondsLeft: duration,
    elapsed: 0,
    transcript: '',
    error: '',
    audioUrl: null,
    uploadProgress: 0,
    mediaRecorder: null,
    chunks: [],
    stream: null,
    recognition: null,
    timer: null,
    autoSubmit: false,
    baseTranscript: '',

    init() {
        this.autoSubmit = false;
    },

    get isRecording() {
        return this.state === 'recording';
    },

    start() {
        if (this.state === 'recording' || this.state === 'processing') {
            return;
        }

        if (! navigator.mediaDevices?.getUserMedia || ! window.MediaRecorder) {
            this.error = 'Browser ini tidak mendukung perekaman audio. Gunakan Chrome atau Edge terbaru.';

            return;
        }

        this.error = '';
        this.state = 'starting';
        this.chunks = [];
        this.audioUrl = null;
        this.uploadProgress = 0;
        this.elapsed = 0;
        this.secondsLeft = duration;
        this.baseTranscript = this.$refs.transcript?.value?.trim() ?? '';

        navigator.mediaDevices.getUserMedia({ audio: true })
            .then((stream) => {
                this.stream = stream;
                const preferredType = window.MediaRecorder.isTypeSupported('audio/webm;codecs=opus')
                    ? 'audio/webm;codecs=opus'
                    : '';

                this.mediaRecorder = new MediaRecorder(stream, preferredType ? { mimeType: preferredType } : undefined);
                this.mediaRecorder.ondataavailable = (event) => {
                    if (event.data.size > 0) {
                        this.chunks.push(event.data);
                    }
                };
                this.mediaRecorder.onstop = () => this.finalizeAudio();
                this.mediaRecorder.start(1000);

                this.state = 'recording';
                this.startSpeechRecognition();
                this.startTimer();
            })
            .catch(() => {
                this.state = 'idle';
                this.error = 'Izin mikrofon ditolak. Aktifkan akses mikrofon pada browser lalu coba lagi.';
            });
    },

    startTimer() {
        clearInterval(this.timer);

        this.timer = setInterval(() => {
            this.elapsed += 1;

            if (isExam) {
                this.secondsLeft = Math.max(0, duration - this.elapsed);

                if (this.secondsLeft <= 0) {
                    this.stop(true);
                }
            }
        }, 1000);
    },

    startSpeechRecognition() {
        const Recognition = window.SpeechRecognition || window.webkitSpeechRecognition;

        if (! Recognition) {
            return;
        }

        this.recognition = new Recognition();
        this.recognition.lang = 'ar-SA';
        this.recognition.continuous = true;
        this.recognition.interimResults = true;

        this.recognition.onresult = (event) => {
            let finalText = '';
            let interimText = '';

            for (let index = 0; index < event.results.length; index++) {
                const result = event.results[index];
                const text = result[0]?.transcript ?? '';

                if (result.isFinal) {
                    finalText += `${text} `;
                } else {
                    interimText += text;
                }
            }

            const combined = `${this.baseTranscript} ${finalText}${interimText}`.replace(/\s+/gu, ' ').trimStart();

            if (this.$refs.transcript) {
                this.$refs.transcript.value = combined;
                this.$refs.transcript.dispatchEvent(new Event('input', { bubbles: true }));
            }
        };

        this.recognition.onerror = () => {};

        this.recognition.onend = () => {
            if (this.state === 'recording' && this.recognition) {
                try {
                    this.recognition.start();
                } catch (error) {
                    // Recognition already restarting.
                }
            }
        };

        try {
            this.recognition.start();
        } catch (error) {
            this.recognition = null;
        }
    },

    stop(shouldSubmit = false) {
        if (this.state !== 'recording') {
            return;
        }

        this.autoSubmit = shouldSubmit;
        this.state = 'processing';
        clearInterval(this.timer);

        if (this.recognition) {
            this.recognition.onend = null;
            this.recognition.stop();
        }

        this.mediaRecorder?.stop();
        this.stream?.getTracks().forEach((track) => track.stop());

        this.$wire.set('durationUsed', this.elapsed, false);
    },

    finalizeAudio() {
        if (this.chunks.length === 0) {
            this.state = 'idle';
            this.error = 'Rekaman kosong. Coba rekam ulang.';

            return;
        }

        const type = this.chunks[0]?.type || 'audio/webm';
        const blob = new Blob(this.chunks, { type });
        const extension = type.includes('ogg') ? 'ogg' : 'webm';
        const file = new File([blob], `rekaman-${Date.now()}.${extension}`, { type });

        this.audioUrl = URL.createObjectURL(blob);

        this.$wire.upload(
            'recording',
            file,
            () => {
                this.state = 'recorded';

                if (this.autoSubmit) {
                    this.$wire.submit();
                }
            },
            () => {
                this.state = 'idle';
                this.error = 'Gagal mengunggah rekaman. Periksa koneksi lalu coba lagi.';
            },
            (event) => {
                this.uploadProgress = event.detail.progress;
            }
        );
    },

    reset() {
        clearInterval(this.timer);
        this.state = 'idle';
        this.error = '';
        this.audioUrl = null;
        this.chunks = [];
        this.elapsed = 0;
        this.secondsLeft = duration;
        this.uploadProgress = 0;
        this.autoSubmit = false;
        this.$wire.set('recording', null, false);
    },

    finishAndSubmit() {
        if (this.state === 'recording') {
            this.stop(true);

            return;
        }

        if (this.state === 'processing' || this.state === 'starting') {
            return;
        }

        this.$wire.submit();
    },
});

window.examTimer = ({ duration = 300, isExam = false }) => ({
    secondsLeft: duration,
    elapsed: 0,
    timer: null,
    submitted: false,

    init() {
        this.timer = setInterval(() => {
            if (this.submitted) {
                return;
            }

            this.elapsed += 1;
            this.$wire.set('durationUsed', this.elapsed, false);

            if (isExam) {
                this.secondsLeft = Math.max(0, duration - this.elapsed);

                if (this.secondsLeft <= 0) {
                    this.submitted = true;
                    clearInterval(this.timer);
                    this.$wire.submit();
                }
            }
        }, 1000);
    },

    destroy() {
        clearInterval(this.timer);
    },
});

window.arabicKeyboard = () => ({
    insert(character) {
        const area = this.$refs.area;

        if (! area) {
            return;
        }

        const start = area.selectionStart ?? area.value.length;
        const end = area.selectionEnd ?? area.value.length;

        area.setRangeText(character, start, end, 'end');
        area.focus();
        area.dispatchEvent(new Event('input', { bubbles: true }));
    },

    backspace() {
        const area = this.$refs.area;

        if (! area) {
            return;
        }

        const start = area.selectionStart ?? area.value.length;
        const end = area.selectionEnd ?? area.value.length;

        if (start !== end) {
            area.setRangeText('', start, end, 'end');
        } else if (start > 0) {
            const before = Array.from(area.value.slice(0, start));
            before.pop();
            area.value = before.join('') + area.value.slice(end);
            area.selectionStart = area.selectionEnd = start - 1;
        }

        area.focus();
        area.dispatchEvent(new Event('input', { bubbles: true }));
    },

    words() {
        const value = this.$refs.area?.value?.trim() ?? '';

        return value === '' ? 0 : value.split(ARABIC_WORD_SPLIT).filter(Boolean).length;
    },
});

window.speakArabic = (text) => {
    if (! ('speechSynthesis' in window) || ! text) {
        return;
    }

    window.speechSynthesis.cancel();

    const utterance = new SpeechSynthesisUtterance(text);
    utterance.lang = 'ar-SA';
    utterance.rate = 0.82;
    utterance.pitch = 1;

    const arabicVoice = window.speechSynthesis
        .getVoices()
        .find((voice) => voice.lang?.toLowerCase().startsWith('ar'));

    if (arabicVoice) {
        utterance.voice = arabicVoice;
    }

    window.speechSynthesis.speak(utterance);
};


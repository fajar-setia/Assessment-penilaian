<?php

namespace App\Filament\Resources;

use App\Enums\SkillType;
use App\Enums\SubmissionStatus;
use App\Filament\Resources\SubmissionResource\Pages;
use App\Models\Submission;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\HtmlString;

class SubmissionResource extends Resource
{
    protected static ?string $model = Submission::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationGroup = 'Evaluasi & Nilai';

    protected static ?string $navigationLabel = 'Hasil Pengerjaan';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'Hasil Pengerjaan';

    protected static ?string $pluralModelLabel = 'Hasil Pengerjaan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Placeholder::make('answer_preview')
                    ->hiddenLabel()
                    ->content(fn (?Submission $record): HtmlString => $record
                        ? new HtmlString(view('filament.submissions.answer-preview', ['submission' => $record])->render())
                        : new HtmlString(''))
                    ->columnSpanFull()
                    ->visibleOn('edit'),
                Forms\Components\Section::make('Penilaian Rubrik')
                    ->description('Skala 0–100. Nilai total dihitung otomatis dari rata-rata tiga kriteria.')
                    ->schema([
                        Forms\Components\TextInput::make('score_fluency')
                            ->label('Kelancaran / Kesesuaian Tema')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->default(0)
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => $set(
                                'total_score',
                                (int) round(((int) $get('score_fluency') + (int) $get('score_grammar') + (int) $get('score_pronunciation')) / 3)
                            )),
                        Forms\Components\TextInput::make('score_grammar')
                            ->label('Qawaid / Nahwu–Sharaf')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->default(0)
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => $set(
                                'total_score',
                                (int) round(((int) $get('score_fluency') + (int) $get('score_grammar') + (int) $get('score_pronunciation')) / 3)
                            )),
                        Forms\Components\TextInput::make('score_pronunciation')
                            ->label('Makhraj / Imla')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->default(0)
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set) => $set(
                                'total_score',
                                (int) round(((int) $get('score_fluency') + (int) $get('score_grammar') + (int) $get('score_pronunciation')) / 3)
                            )),
                        Forms\Components\TextInput::make('total_score')
                            ->label('Nilai Total (otomatis)')
                            ->numeric()
                            ->disabled()
                            ->dehydrated(false)
                            ->suffix('/ 100'),
                        Forms\Components\Textarea::make('teacher_feedback')
                            ->label('Catatan Koreksi Guru')
                            ->rows(4)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with(['user', 'assessment']))
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Siswa')
                    ->description(fn (Submission $record): ?string => $record->user?->class_name)
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('assessment.title')
                    ->label('Soal')
                    ->wrap()
                    ->searchable(),
                Tables\Columns\TextColumn::make('assessment.skill_type')
                    ->label('Maharah')
                    ->badge(),
                Tables\Columns\TextColumn::make('total_score')
                    ->label('Nilai')
                    ->sortable()
                    ->weight('bold')
                    ->color(fn (int $state): string => match (true) {
                        $state >= 80 => 'success',
                        $state >= 60 => 'warning',
                        default => 'danger',
                    }),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('keyword_score')
                    ->label('Kata Kunci')
                    ->state(fn (Submission $record): string => $record->keywordPercentage().'%')
                    ->badge()
                    ->color('gray')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dikumpulkan')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options(SubmissionStatus::class),
                Tables\Filters\SelectFilter::make('skill_type')
                    ->label('Jenis Maharah')
                    ->options(SkillType::class)
                    ->query(fn (Builder $query, array $data): Builder => $query->when(
                        $data['value'] ?? null,
                        fn (Builder $query, string $value) => $query->whereHas(
                            'assessment',
                            fn (Builder $query) => $query->where('skill_type', $value)
                        )
                    )),
                Tables\Filters\SelectFilter::make('class_name')
                    ->label('Kelas')
                    ->options(fn (): array => User::query()
                        ->whereNotNull('class_name')
                        ->distinct()
                        ->orderBy('class_name')
                        ->pluck('class_name', 'class_name')
                        ->all())
                    ->query(fn (Builder $query, array $data): Builder => $query->when(
                        $data['value'] ?? null,
                        fn (Builder $query, string $value) => $query->whereHas(
                            'user',
                            fn (Builder $query) => $query->where('class_name', $value)
                        )
                    )),
                Tables\Filters\SelectFilter::make('assessment_id')
                    ->label('Soal')
                    ->relationship('assessment', 'title')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Koreksi')
                    ->icon('heroicon-o-pencil-square'),
            ])
            ->headerActions([
                Tables\Actions\Action::make('export')
                    ->label('Export CSV / Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->url(fn (): string => route('submissions.export'))
                    ->openUrlInNewTab(),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getNavigationBadge(): ?string
    {
        $pending = Submission::where('status', SubmissionStatus::Pending)->count();

        return $pending > 0 ? (string) $pending : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSubmissions::route('/'),
            'edit' => Pages\EditSubmission::route('/{record}/edit'),
        ];
    }
}

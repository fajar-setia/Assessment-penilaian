<?php

namespace App\Filament\Resources;

use App\Enums\AssessmentLevel;
use App\Enums\AssessmentMode;
use App\Enums\SkillType;
use App\Filament\Resources\AssessmentResource\Pages;
use App\Models\Assessment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AssessmentResource extends Resource
{
    protected static ?string $model = Assessment::class;

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationGroup = 'Manajemen Ujian';

    protected static ?string $navigationLabel = 'Bank Soal';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'Soal';

    protected static ?string $pluralModelLabel = 'Bank Soal';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Soal')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Judul Ujian / Latihan')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),
                        Forms\Components\Select::make('skill_type')
                            ->label('Jenis Maharah')
                            ->options(SkillType::class)
                            ->required(),
                        Forms\Components\Select::make('mode')
                            ->label('Mode')
                            ->options(AssessmentMode::class)
                            ->required(),
                        Forms\Components\Select::make('level')
                            ->label('Level')
                            ->options(AssessmentLevel::class)
                            ->required(),
                        Forms\Components\TextInput::make('duration_seconds')
                            ->label('Durasi (detik)')
                            ->numeric()
                            ->minValue(10)
                            ->maxValue(3600)
                            ->default(120)
                            ->required(),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true)
                            ->inline(false),
                    ])
                    ->columns(2),
                Forms\Components\Section::make('Teks Soal')
                    ->schema([
                        Forms\Components\Textarea::make('prompt_ar')
                            ->label('Soal / Instruksi (Bahasa Arab)')
                            ->required()
                            ->rows(5)
                            ->extraInputAttributes([
                                'dir' => 'rtl',
                                'lang' => 'ar',
                                'style' => 'font-family: Amiri, Cairo, serif; font-size: 1.25rem; line-height: 2.1;',
                            ])
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('prompt_id')
                            ->label('Terjemahan / Panduan (Bahasa Indonesia)')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
                Forms\Components\Section::make('Kata Kunci Otomatis')
                    ->description('Kata kunci yang dicari pada transkrip siswa. Pencocokan mengabaikan harakat.')
                    ->schema([
                        Forms\Components\TagsInput::make('keywords')
                            ->label('Kata Kunci')
                            ->placeholder('Tambahkan kata kunci Arab...')
                            ->separator(',')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable()
                    ->wrap(),
                Tables\Columns\TextColumn::make('skill_type')
                    ->label('Maharah')
                    ->badge()
                    ->sortable(),
                Tables\Columns\TextColumn::make('mode')
                    ->label('Mode')
                    ->badge()
                    ->color(fn (AssessmentMode $state): string => $state === AssessmentMode::Exam ? 'danger' : 'success'),
                Tables\Columns\TextColumn::make('level')
                    ->label('Level')
                    ->badge(),
                Tables\Columns\TextColumn::make('duration_seconds')
                    ->label('Durasi')
                    ->formatStateUsing(fn (int $state): string => sprintf('%d:%02d', intdiv($state, 60), $state % 60))
                    ->sortable(),
                Tables\Columns\TextColumn::make('submissions_count')
                    ->label('Pengerjaan')
                    ->counts('submissions')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('skill_type')
                    ->label('Maharah')
                    ->options(SkillType::class),
                Tables\Filters\SelectFilter::make('mode')
                    ->label('Mode')
                    ->options(AssessmentMode::class),
                Tables\Filters\SelectFilter::make('level')
                    ->label('Level')
                    ->options(AssessmentLevel::class),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAssessments::route('/'),
            'create' => Pages\CreateAssessment::route('/create'),
            'edit' => Pages\EditAssessment::route('/{record}/edit'),
        ];
    }
}

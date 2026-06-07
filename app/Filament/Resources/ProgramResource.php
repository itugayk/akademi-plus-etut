<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProgramResource\Pages;
use App\Models\Program;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProgramResource extends Resource
{
    protected static ?string $model = Program::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Eğitim';

    protected static ?string $navigationLabel = 'Programlar';

    protected static ?string $modelLabel = 'Program';

    protected static ?string $pluralModelLabel = 'Programlar';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Genel Bilgiler')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Program Adı')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('slug', \Str::slug($state)))
                            ->maxLength(255),
                        Forms\Components\TextInput::make('slug')
                            ->label('URL (slug)')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Select::make('level')
                            ->label('Kademe / Sınav')
                            ->options([
                                'lgs' => 'LGS Hazırlık',
                                'yks' => 'YKS Hazırlık',
                                'birebir' => 'Birebir Ders',
                                'grup' => 'Grup Dersi',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('subtitle')
                            ->label('Alt Başlık')
                            ->maxLength(255),
                        Forms\Components\Textarea::make('summary')
                            ->label('Kısa Özet')
                            ->rows(2)
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('description')
                            ->label('Detaylı Açıklama')
                            ->rows(6)
                            ->columnSpanFull(),
                        Forms\Components\TagsInput::make('subjects')
                            ->label('Dersler')
                            ->placeholder('Ders ekle...')
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Program Detayları')
                    ->schema([
                        Forms\Components\TextInput::make('duration')
                            ->label('Süre')
                            ->placeholder('ör: 8 ay'),
                        Forms\Components\TextInput::make('schedule')
                            ->label('Gün / Saat')
                            ->placeholder('ör: Hafta içi 4 gün'),
                        Forms\Components\TextInput::make('capacity')
                            ->label('Kontenjan')
                            ->required()->numeric()->default(20),
                        Forms\Components\TextInput::make('enrolled')
                            ->label('Kayıtlı Öğrenci')
                            ->required()->numeric()->default(0),
                        Forms\Components\TextInput::make('price')
                            ->label('Ücret')
                            ->numeric()->prefix('₺'),
                    ])->columns(3),

                Forms\Components\Section::make('Görünüm & Durum')
                    ->schema([
                        Forms\Components\TextInput::make('icon')
                            ->label('İkon (heroicon)')
                            ->default('heroicon-o-academic-cap'),
                        Forms\Components\Select::make('color')
                            ->label('Renk')
                            ->options(['brand' => 'İndigo', 'accent' => 'Turuncu'])
                            ->default('brand'),
                        Forms\Components\FileUpload::make('image')
                            ->label('Görsel')
                            ->image()
                            ->directory('programs'),
                        Forms\Components\TextInput::make('sort_order')
                            ->label('Sıra')
                            ->required()->numeric()->default(0),
                        Forms\Components\Toggle::make('is_featured')
                            ->label('Öne Çıkan'),
                        Forms\Components\Toggle::make('is_active')
                            ->label('Aktif')
                            ->default(true),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Program')
                    ->description(fn (Program $r) => $r->subtitle)
                    ->searchable()->sortable(),
                Tables\Columns\TextColumn::make('level')
                    ->label('Kademe')
                    ->badge()
                    ->formatStateUsing(fn (Program $r) => $r->level_label)
                    ->color(fn ($state) => match ($state) {
                        'lgs' => 'info',
                        'yks' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('enrolled')
                    ->label('Doluluk')
                    ->formatStateUsing(fn (Program $r) => "{$r->enrolled} / {$r->capacity}")
                    ->badge()
                    ->color(fn (Program $r) => $r->available_seats <= 0 ? 'danger' : ($r->available_seats <= 3 ? 'warning' : 'success')),
                Tables\Columns\TextColumn::make('price')
                    ->label('Ücret')
                    ->money('TRY')
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_featured')
                    ->label('Öne Çıkan')->boolean(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')->boolean(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Sıra')->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('level')
                    ->label('Kademe')
                    ->options([
                        'lgs' => 'LGS', 'yks' => 'YKS', 'birebir' => 'Birebir', 'grup' => 'Grup',
                    ]),
                Tables\Filters\TernaryFilter::make('is_active')->label('Aktif'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPrograms::route('/'),
            'create' => Pages\CreateProgram::route('/create'),
            'edit' => Pages\EditProgram::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ApplicationResource\Pages;
use App\Models\Application;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ApplicationResource extends Resource
{
    protected static ?string $model = Application::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox-arrow-down';

    protected static ?string $navigationGroup = 'Başvurular';

    protected static ?string $navigationLabel = 'Ön Kayıt Başvuruları';

    protected static ?string $modelLabel = 'Başvuru';

    protected static ?string $pluralModelLabel = 'Başvurular';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return (string) static::getModel()::where('status', 'new')->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Öğrenci & Veli Bilgileri')
                    ->schema([
                        Forms\Components\Select::make('program_id')
                            ->label('Program')
                            ->relationship('program', 'name')
                            ->searchable()->preload(),
                        Forms\Components\TextInput::make('student_name')
                            ->label('Öğrenci Adı')->required(),
                        Forms\Components\TextInput::make('student_grade')
                            ->label('Sınıf Düzeyi'),
                        Forms\Components\TextInput::make('parent_name')
                            ->label('Veli Adı'),
                        Forms\Components\TextInput::make('phone')
                            ->label('Telefon')->tel()->required(),
                        Forms\Components\TextInput::make('email')
                            ->label('E-posta')->email(),
                        Forms\Components\Textarea::make('message')
                            ->label('Mesaj')->rows(3)->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Başvuru Yönetimi')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label('Durum')
                            ->options(Application::STATUSES)
                            ->default('new')
                            ->required(),
                        Forms\Components\Textarea::make('admin_note')
                            ->label('Yönetici Notu')->rows(3),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('student_name')
                    ->label('Öğrenci')
                    ->description(fn (Application $r) => $r->student_grade)
                    ->searchable()->sortable(),
                Tables\Columns\TextColumn::make('program.name')
                    ->label('Program')->badge()->color('info'),
                Tables\Columns\TextColumn::make('parent_name')
                    ->label('Veli')->searchable(),
                Tables\Columns\TextColumn::make('phone')
                    ->label('Telefon')->icon('heroicon-m-phone')->copyable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Durum')
                    ->badge()
                    ->formatStateUsing(fn (Application $r) => $r->status_label)
                    ->color(fn ($state) => match ($state) {
                        'new' => 'warning',
                        'contacted' => 'info',
                        'enrolled' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tarih')->dateTime('d.m.Y H:i')->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Durum')->options(Application::STATUSES),
                Tables\Filters\SelectFilter::make('program_id')
                    ->label('Program')->relationship('program', 'name'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListApplications::route('/'),
            'create' => Pages\CreateApplication::route('/create'),
            'edit' => Pages\EditApplication::route('/{record}/edit'),
        ];
    }
}

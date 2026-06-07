<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AnnouncementResource\Pages;
use App\Models\Announcement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AnnouncementResource extends Resource
{
    protected static ?string $model = Announcement::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';

    protected static ?string $navigationGroup = 'İçerik';

    protected static ?string $navigationLabel = 'Duyurular';

    protected static ?string $modelLabel = 'Duyuru';

    protected static ?string $pluralModelLabel = 'Duyurular';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\TextInput::make('title')->label('Başlık')->required()->columnSpanFull(),
                Forms\Components\Select::make('type')->label('Tür')->options(Announcement::TYPES)->default('genel')->required(),
                Forms\Components\DatePicker::make('starts_at')->label('Tarih'),
                Forms\Components\Textarea::make('body')->label('İçerik')->rows(4)->columnSpanFull(),
                Forms\Components\Toggle::make('is_pinned')->label('Sabitlenmiş'),
                Forms\Components\Toggle::make('is_published')->label('Yayında')->default(true),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Başlık')->searchable()->sortable()->wrap(),
                Tables\Columns\TextColumn::make('type')->label('Tür')->badge()
                    ->formatStateUsing(fn ($state) => Announcement::TYPES[$state] ?? $state)
                    ->color(fn ($state) => match ($state) {
                        'deneme' => 'warning', 'kayit' => 'success', 'etkinlik' => 'info', default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('starts_at')->label('Tarih')->date('d.m.Y')->sortable(),
                Tables\Columns\IconColumn::make('is_pinned')->label('Sabit')->boolean(),
                Tables\Columns\IconColumn::make('is_published')->label('Yayında')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')->label('Tür')->options(Announcement::TYPES),
                Tables\Filters\TernaryFilter::make('is_published')->label('Yayında'),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAnnouncements::route('/'),
            'create' => Pages\CreateAnnouncement::route('/create'),
            'edit' => Pages\EditAnnouncement::route('/{record}/edit'),
        ];
    }
}

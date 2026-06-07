<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SuccessStatResource\Pages;
use App\Models\SuccessStat;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SuccessStatResource extends Resource
{
    protected static ?string $model = SuccessStat::class;

    protected static ?string $navigationIcon = 'heroicon-o-trophy';

    protected static ?string $navigationGroup = 'İçerik';

    protected static ?string $navigationLabel = 'Başarı Rakamları';

    protected static ?string $modelLabel = 'Başarı Rakamı';

    protected static ?string $pluralModelLabel = 'Başarı Rakamları';

    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('label')->label('Etiket')->required(),
            Forms\Components\TextInput::make('value')->label('Değer')->numeric()->required(),
            Forms\Components\TextInput::make('suffix')->label('Son ek')->placeholder('+ veya %'),
            Forms\Components\TextInput::make('icon')->label('İkon (heroicon)')->default('heroicon-o-trophy'),
            Forms\Components\TextInput::make('sort_order')->label('Sıra')->numeric()->default(0),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('label')->label('Etiket')->searchable(),
                Tables\Columns\TextColumn::make('value')->label('Değer')->sortable()
                    ->formatStateUsing(fn (SuccessStat $r) => $r->value . $r->suffix),
                Tables\Columns\TextColumn::make('icon')->label('İkon'),
                Tables\Columns\TextColumn::make('sort_order')->label('Sıra')->sortable(),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSuccessStats::route('/'),
            'create' => Pages\CreateSuccessStat::route('/create'),
            'edit' => Pages\EditSuccessStat::route('/{record}/edit'),
        ];
    }
}

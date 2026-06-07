<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static ?string $navigationGroup = 'İçerik';

    protected static ?string $navigationLabel = 'Öğrenci / Veli Yorumları';

    protected static ?string $modelLabel = 'Yorum';

    protected static ?string $pluralModelLabel = 'Yorumlar';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\TextInput::make('name')->label('Ad Soyad')->required(),
                Forms\Components\Select::make('role')->label('Rol')->options(Testimonial::ROLES)->default('ogrenci')->required(),
                Forms\Components\TextInput::make('detail')->label('Detay')->placeholder('ör: LGS 2025 · Fen Lisesi'),
                Forms\Components\Select::make('rating')->label('Puan')
                    ->options([5 => '★★★★★', 4 => '★★★★', 3 => '★★★', 2 => '★★', 1 => '★'])->default(5),
                Forms\Components\FileUpload::make('photo')->label('Fotoğraf')->image()->avatar()->directory('testimonials'),
                Forms\Components\TextInput::make('sort_order')->label('Sıra')->numeric()->default(0),
                Forms\Components\Textarea::make('content')->label('Yorum')->rows(4)->required()->columnSpanFull(),
                Forms\Components\Toggle::make('is_published')->label('Yayında')->default(true),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Ad')
                    ->description(fn (Testimonial $r) => $r->detail)->searchable(),
                Tables\Columns\TextColumn::make('role')->label('Rol')->badge()
                    ->formatStateUsing(fn ($state) => Testimonial::ROLES[$state] ?? $state),
                Tables\Columns\TextColumn::make('rating')->label('Puan')
                    ->formatStateUsing(fn ($state) => str_repeat('★', (int) $state))->color('warning'),
                Tables\Columns\TextColumn::make('content')->label('Yorum')->limit(50)->wrap(),
                Tables\Columns\IconColumn::make('is_published')->label('Yayında')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('role')->label('Rol')->options(Testimonial::ROLES),
                Tables\Filters\TernaryFilter::make('is_published')->label('Yayında'),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTestimonials::route('/'),
            'create' => Pages\CreateTestimonial::route('/create'),
            'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}

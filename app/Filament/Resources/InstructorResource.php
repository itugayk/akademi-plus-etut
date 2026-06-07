<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InstructorResource\Pages;
use App\Models\Instructor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InstructorResource extends Resource
{
    protected static ?string $model = Instructor::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    protected static ?string $navigationGroup = 'Eğitim';

    protected static ?string $navigationLabel = 'Eğitmenler';

    protected static ?string $modelLabel = 'Eğitmen';

    protected static ?string $pluralModelLabel = 'Eğitmenler';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\TextInput::make('name')
                    ->label('Ad Soyad')->required()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('slug', \Str::slug($state))),
                Forms\Components\TextInput::make('slug')->label('URL (slug)')->required(),
                Forms\Components\TextInput::make('title')->label('Ünvan'),
                Forms\Components\TextInput::make('branch')->label('Branş'),
                Forms\Components\TextInput::make('experience_years')->label('Deneyim (yıl)')->numeric(),
                Forms\Components\FileUpload::make('photo')->label('Fotoğraf')->image()->directory('instructors')->avatar(),
                Forms\Components\Textarea::make('bio')->label('Hakkında')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('sort_order')->label('Sıra')->numeric()->default(0),
                Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\ImageColumn::make('photo')->label('Foto')->circular()
                    ->defaultImageUrl(fn (Instructor $r) => 'https://ui-avatars.com/api/?background=4f46e5&color=fff&name=' . urlencode($r->name)),
                Tables\Columns\TextColumn::make('name')->label('Ad Soyad')
                    ->description(fn (Instructor $r) => $r->title)->searchable()->sortable(),
                Tables\Columns\TextColumn::make('branch')->label('Branş')->badge()->color('info'),
                Tables\Columns\TextColumn::make('experience_years')->label('Deneyim')
                    ->suffix(' yıl')->sortable(),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
                Tables\Columns\TextColumn::make('sort_order')->label('Sıra')->sortable(),
            ])
            ->filters([Tables\Filters\TernaryFilter::make('is_active')->label('Aktif')])
            ->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInstructors::route('/'),
            'create' => Pages\CreateInstructor::route('/create'),
            'edit' => Pages\EditInstructor::route('/{record}/edit'),
        ];
    }
}

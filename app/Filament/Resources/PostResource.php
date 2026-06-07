<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostResource\Pages;
use App\Models\Post;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static ?string $navigationGroup = 'İçerik';

    protected static ?string $navigationLabel = 'Blog Yazıları';

    protected static ?string $modelLabel = 'Blog Yazısı';

    protected static ?string $pluralModelLabel = 'Blog Yazıları';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\TextInput::make('title')->label('Başlık')->required()->columnSpanFull()
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, Forms\Set $set) => $set('slug', \Str::slug($state))),
                Forms\Components\TextInput::make('slug')->label('URL (slug)')->required(),
                Forms\Components\Select::make('category')->label('Kategori')->options(Post::CATEGORIES)->default('sinav-rehberi')->required(),
                Forms\Components\TextInput::make('author')->label('Yazar'),
                Forms\Components\TextInput::make('read_minutes')->label('Okuma süresi (dk)')->numeric()->default(4),
                Forms\Components\DateTimePicker::make('published_at')->label('Yayın Tarihi')->seconds(false)->default(now()),
                Forms\Components\FileUpload::make('cover_image')->label('Kapak Görseli')->image()->directory('posts')->columnSpanFull(),
                Forms\Components\Textarea::make('excerpt')->label('Özet')->rows(2)->columnSpanFull(),
                Forms\Components\Textarea::make('body')->label('İçerik')->rows(10)->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image')->label('Kapak')
                    ->defaultImageUrl('https://placehold.co/120x80/4f46e5/fff?text=Blog'),
                Tables\Columns\TextColumn::make('title')->label('Başlık')->searchable()->sortable()->wrap(),
                Tables\Columns\TextColumn::make('category')->label('Kategori')->badge()
                    ->formatStateUsing(fn ($state) => Post::CATEGORIES[$state] ?? $state),
                Tables\Columns\TextColumn::make('author')->label('Yazar'),
                Tables\Columns\TextColumn::make('published_at')->label('Yayın')->dateTime('d.m.Y')->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('category')->label('Kategori')->options(Post::CATEGORIES),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPosts::route('/'),
            'create' => Pages\CreatePost::route('/create'),
            'edit' => Pages\EditPost::route('/{record}/edit'),
        ];
    }
}

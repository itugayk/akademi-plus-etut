<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExamScheduleResource\Pages;
use App\Models\ExamSchedule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExamScheduleResource extends Resource
{
    protected static ?string $model = ExamSchedule::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationGroup = 'Eğitim';

    protected static ?string $navigationLabel = 'Deneme Sınavı Takvimi';

    protected static ?string $modelLabel = 'Deneme Sınavı';

    protected static ?string $pluralModelLabel = 'Deneme Sınavları';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->schema([
                Forms\Components\TextInput::make('title')->label('Sınav Adı')->required()->columnSpanFull(),
                Forms\Components\Select::make('exam_type')->label('Tür')
                    ->options(ExamSchedule::TYPES)->default('lgs')->required(),
                Forms\Components\DateTimePicker::make('held_at')->label('Tarih & Saat')->required()->seconds(false),
                Forms\Components\TextInput::make('duration')->label('Süre')->placeholder('ör: 155 dk'),
                Forms\Components\TextInput::make('capacity')->label('Kontenjan')->numeric(),
                Forms\Components\TextInput::make('location')->label('Yer'),
                Forms\Components\Toggle::make('registration_open')->label('Kayıt Açık')->default(true),
                Forms\Components\Textarea::make('description')->label('Açıklama')->rows(3)->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('held_at')
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Sınav')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('exam_type')->label('Tür')->badge()
                    ->formatStateUsing(fn ($state) => ExamSchedule::TYPES[$state] ?? $state),
                Tables\Columns\TextColumn::make('held_at')->label('Tarih')->dateTime('d.m.Y H:i')->sortable(),
                Tables\Columns\TextColumn::make('location')->label('Yer'),
                Tables\Columns\TextColumn::make('capacity')->label('Kontenjan'),
                Tables\Columns\IconColumn::make('registration_open')->label('Kayıt')->boolean(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('exam_type')->label('Tür')->options(ExamSchedule::TYPES),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListExamSchedules::route('/'),
            'create' => Pages\CreateExamSchedule::route('/create'),
            'edit' => Pages\EditExamSchedule::route('/{record}/edit'),
        ];
    }
}

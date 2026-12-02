<?php

namespace App\Filament\Desk;

use App\Filament\Desk\SatiPageResource\Pages;
use App\Models\SatiPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SatiPageResource extends Resource
{
    protected static ?string $model = SatiPage::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Journal';

    protected static ?string $modelLabel = 'Mindfulness Journal';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('page_title')->label('Page')->required()->maxLength(180),
                Forms\Components\DatePicker::make('noted_on')->label('Date'),
                Forms\Components\TextInput::make('body_feel')->label('Body')->required()->maxLength(180),
                Forms\Components\TextInput::make('mood_word')->label('Mood')->required()->maxLength(180),
                Forms\Components\TextInput::make('minutes')->label('Minutes')->numeric(),
                Forms\Components\Toggle::make('private')->label('Private'),
                Forms\Components\Textarea::make('words')->label('Words')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('page_title')->label('Page')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('noted_on')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('body_feel')->label('Body')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('mood_word')->label('Mood')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('minutes')->label('Minutes')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('private')->label('Private')->boolean(),
                Tables\Columns\TextColumn::make('words')->label('Words')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}

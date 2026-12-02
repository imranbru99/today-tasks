<?php

namespace App\Filament\Desk;

use App\Filament\Desk\TodayItemResource\Pages;
use App\Models\TodayItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TodayItemResource extends Resource
{
    protected static ?string $model = TodayItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-sun';

    protected static ?string $navigationLabel = 'Today';

    protected static ?string $modelLabel = 'Today Tasks';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('task')->label('Task')->required()->maxLength(180),
                Forms\Components\Toggle::make('must')->label('Must happen today'),
                Forms\Components\TextInput::make('order_no')->label('Order')->numeric(),
                Forms\Components\Toggle::make('carried')->label('Carried from yesterday'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('task')->label('Task')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('must')->label('Must happen today')->boolean(),
                Tables\Columns\TextColumn::make('order_no')->label('Order')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('carried')->label('Carried from yesterday')->boolean(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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

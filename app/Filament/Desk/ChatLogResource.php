<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ChatLogResource\Pages;
use App\Models\ChatLog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ChatLogResource extends Resource
{
    protected static ?string $model = ChatLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left';

    protected static ?string $navigationLabel = 'Chats';

    protected static ?string $modelLabel = 'Live Chat Log';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\Textarea::make('summary')->label('Summary')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('agent')->label('Agent')->required()->maxLength(180),
                Forms\Components\DatePicker::make('on_date')->label('Date'),
                Forms\Components\Toggle::make('resolved')->label('Resolved'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('summary')->label('Summary')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('agent')->label('Agent')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('on_date')->label('Date')->date()->sortable(),
                Tables\Columns\IconColumn::make('resolved')->label('Resolved')->boolean(),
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

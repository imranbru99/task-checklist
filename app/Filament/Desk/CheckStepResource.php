<?php

namespace App\Filament\Desk;

use App\Filament\Desk\CheckStepResource\Pages;
use App\Models\CheckStep;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CheckStepResource extends Resource
{
    protected static ?string $model = CheckStep::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static ?string $navigationLabel = 'Checks';

    protected static ?string $modelLabel = 'Task Checklist';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('checklist')->label('Checklist')->required()->maxLength(180),
                Forms\Components\TextInput::make('step')->label('Step')->required()->maxLength(180),
                Forms\Components\TextInput::make('step_no')->label('Step number')->numeric(),
                Forms\Components\Toggle::make('checked')->label('Checked'),
                Forms\Components\Textarea::make('hint')->label('Hint')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('checklist')->label('Checklist')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('step')->label('Step')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('step_no')->label('Step number')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('checked')->label('Checked')->boolean(),
                Tables\Columns\TextColumn::make('hint')->label('Hint')->limit(40)->toggleable(),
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

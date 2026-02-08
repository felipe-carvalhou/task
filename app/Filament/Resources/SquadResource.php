<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SquadResource\Pages;
use App\Filament\Resources\SquadResource\RelationManagers;
use App\Models\Squad;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SquadResource extends Resource
{
    protected static ?string $navigationGroup = 'Sistema';
    protected static ?string $model = Squad::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // ADICIONANDO O CAMPO NOME QUE FALTAVA
                Forms\Components\TextInput::make('name')
                    ->label('Nome do Squad')
                    ->required() // Obriga a digitar
                    ->maxLength(255)
                    ->placeholder('Ex: Financeiro, Mobile, Marketplace'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // ADICIONANDO A COLUNA PARA LISTAR
                Tables\Columns\TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y H:i')
                    ->label('Criado em')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
    Tables\Actions\EditAction::make()
        ->modalHeading('Editar Squad')
        ->modalWidth('md'), // Tamanho da janelinha
    Tables\Actions\DeleteAction::make(),
])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSquads::route('/'),
           /*  'create' => Pages\CreateSquad::route('/create'),
            'edit' => Pages\EditSquad::route('/{record}/edit'), */
        ];
    }
}

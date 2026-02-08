<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ChangelogResource\Pages;
use App\Filament\Resources\ChangelogResource\RelationManagers;
use App\Models\Changelog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ChangelogResource extends Resource
{
    protected static ?string $model = Changelog::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

   public static function form(Form $form): Form
{
    return $form
        ->schema([
            // Selecionar Projeto
            Forms\Components\Select::make('project_id')
                ->relationship('project', 'name')
                ->required()
                ->label('Projeto'),

            // Data do Deploy
            Forms\Components\DatePicker::make('deploy_date')
                ->required()
                ->default(now())
                ->label('Data do Deploy'),

            // Quem fez o deploy (Responsável)
            Forms\Components\Select::make('user_id')
                ->relationship('author', 'name') // Usa a relação 'author' do Model
                ->required()
                ->label('Responsável pelo Deploy'),

            // Versão (ex: v1.0.2)
            Forms\Components\TextInput::make('version')
                ->required()
                ->label('Versão')
                ->placeholder('v1.0.0'),

            // Status do Deploy
            Forms\Components\Select::make('status')
                ->options([
                    'pending' => 'Pendente',
                    'deployed' => 'Deploy Realizado',
                    'rollback' => 'Rollback (Revertido)',
                ])
                ->default('pending')
                ->required()
                ->label('Status'),

            // Vínculo com a Task do Backlog
            Forms\Components\Select::make('backlog_id')
                ->relationship('backlog', 'task_name') // Mostra o nome da task
                ->searchable()
                ->preload()
                ->label('Task Relacionada'),

                // Dentro do schema([...]) do método form:
Forms\Components\Textarea::make('description')
    ->label('Release Notes / Descrição')
    ->rows(3)
    ->columnSpanFull(), // Ocupa a largura toda
        ]);
}

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('project.name')
                ->label('Projeto')
                ->sortable(),

            Tables\Columns\TextColumn::make('version')
                ->label('Versão')
                ->searchable(),

            Tables\Columns\TextColumn::make('status')
                ->badge()
                ->colors([
                    'gray' => 'pending',
                    'success' => 'deployed',
                    'danger' => 'rollback',
                ])
                ->label('Status'),

            Tables\Columns\TextColumn::make('deploy_date')
                ->date('d/m/Y')
                ->label('Data'),

            Tables\Columns\TextColumn::make('author.name')
                ->label('Responsável'),
        ])
        ->filters([
            //
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListChangelogs::route('/'),
            'create' => Pages\CreateChangelog::route('/create'),
            'edit' => Pages\EditChangelog::route('/{record}/edit'),
        ];
    }
}

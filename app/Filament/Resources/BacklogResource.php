<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BacklogResource\Pages;
use App\Filament\Resources\BacklogResource\RelationManagers;
use App\Models\Backlog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BacklogResource extends Resource
{
    protected static ?string $model = Backlog::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            // Selecionar o Projeto
            Forms\Components\Select::make('project_id')
                ->relationship('project', 'name')
                ->required()
                ->label('Projeto'),

            // Nome da Tarefa
            Forms\Components\TextInput::make('task_name')
                ->required()
                ->maxLength(255)
                ->label('Nome da Tarefa'),

            // Tipo (Feature, Bugfix, etc)
            Forms\Components\Select::make('type')
                ->options([
                    'feature' => 'Feature',
                    'bugfix' => 'Bugfix',
                    'new_screen' => 'Nova Tela',
                ])
                ->required()
                ->label('Tipo'),

            // Status
            Forms\Components\Select::make('status')
                ->options([
                    'pending' => 'Pendente',
                    'in_progress' => 'Em Progresso',
                    'done' => 'Concluído',
                ])
                ->default('pending')
                ->required()
                ->label('Status'),

            // Prioridade
            Forms\Components\Select::make('priority')
                ->options([
                    1 => 'Baixa',
                    2 => 'Média',
                    3 => 'Alta',
                ])
                ->default(1)
                ->required()
                ->label('Prioridade'),

            // Responsável (Usa a relação 'assignee' que criamos no Model)
            Forms\Components\Select::make('assigned_to')
                ->relationship('assignee', 'name')
                ->label('Responsável'),

            // Descrição (Ocupa a largura toda)
            Forms\Components\Textarea::make('description')
                ->columnSpanFull()
                ->label('Descrição'),
        ]);
}

   public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('project.name')
                ->label('Projeto')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('task_name')
                ->label('Tarefa')
                ->searchable(),

            // Badge colorida para o Tipo
            Tables\Columns\TextColumn::make('type')
                ->badge()
                ->colors([
                    'success' => 'feature',
                    'danger' => 'bugfix',
                    'warning' => 'new_screen',
                ]),

            // Badge colorida para o Status
            Tables\Columns\TextColumn::make('status')
                ->badge()
                ->colors([
                    'gray' => 'pending',
                    'warning' => 'in_progress',
                    'success' => 'done',
                ]),

            Tables\Columns\TextColumn::make('priority')
                ->formatStateUsing(fn (string $state): string => match ($state) {
                    '1' => 'Baixa',
                    '2' => 'Média',
                    '3' => 'Alta',
                    default => $state,
                })
                ->sortable(),

            Tables\Columns\TextColumn::make('assignee.name')
                ->label('Responsável'),
        ])
        ->filters([
            // Filtro para achar tasks por Status
            Tables\Filters\SelectFilter::make('status')
                ->options([
                    'pending' => 'Pendente',
                    'in_progress' => 'Em Progresso',
                    'done' => 'Concluído',
                ]),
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBacklogs::route('/'),
            'create' => Pages\CreateBacklog::route('/create'),
            'edit' => Pages\EditBacklog::route('/{record}/edit'),
        ];
    }
}

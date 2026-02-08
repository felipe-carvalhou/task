<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

// IMPORTANTE: Adicionei estes imports para o layout funcionar
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Grid;
use Filament\Infolists\Components\Split;

class ProjectResource extends Resource
{
    protected static ?string $navigationGroup = 'Gestão';
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationLabel = 'Projetos';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detalhes do Projeto')
                    ->schema([
                        Forms\Components\TextInput::make('name')
                            ->label('Nome do Projeto')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\Select::make('squad_id')
                            ->relationship('squad', 'name') 
                            ->label('Squad / Área')
                            ->required()
                            ->preload()
                            ->searchable()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('name')
                                    ->required()
                                    ->label('Nome do Squad'),
                            ]),

                        Forms\Components\TextInput::make('stakeholder_name')
                            ->label('Product Owner / Stakeholder')
                            ->required()
                            ->maxLength(255),
                    ])->columns(2),

                Forms\Components\Section::make('Equipe')
                    ->schema([
                        Forms\Components\Select::make('users')
                            ->relationship('users', 'name')
                            ->multiple()
                            ->preload()
                            ->label('Devs Alocados'),

                        Forms\Components\Textarea::make('description')
                            ->label('Descrição')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    // --- AQUI ENTRA O MÉTODO QUE CRIA O LAYOUT VISUAL ---
   public static function infolist(Infolist $infolist): Infolist
{
    return $infolist
        ->schema([
            // Cabeçalho (Mantive igual)
            Section::make('Resumo do Projeto')
                ->schema([
                    Grid::make(3)->schema([
                        TextEntry::make('name')
                            ->label('Projeto')
                            ->weight('bold')
                            ->size(TextEntry\TextEntrySize::Large),
                        
                        TextEntry::make('squad.name')
                            ->label('Squad')
                            ->badge()
                            ->color('success'),
                            
                        TextEntry::make('stakeholder_name')
                            ->label('Stakeholder')
                            ->icon('heroicon-m-user'),
                    ]),
                    TextEntry::make('description')
                        ->label('Descrição do Projeto')
                        ->markdown()
                        ->placeholder('Sem descrição definida.'),
                ]),

            // GRID DIVIDIDO
            Grid::make(2) 
                ->schema([
                    // ESQUERDA: BACKLOGS COM DESCRIÇÃO
                    Section::make('Backlog (Tarefas)')
                        ->icon('heroicon-o-clipboard-document-list')
                        ->schema([
                            RepeatableEntry::make('backlogs')
                                ->label('')
                                ->schema([
                                    Grid::make(2)->schema([
                                        TextEntry::make('task_name')
                                            ->weight('bold')
                                            ->color('primary'), // Destaque na tarefa
                                            
                                        TextEntry::make('status')
                                            ->badge()
                                            ->alignRight()
                                            ->colors([
                                                'gray' => 'pending',
                                                'warning' => 'in_progress',
                                                'success' => 'done',
                                            ]),
                                    ]),
                                    
                                    // NOVA DESCRIÇÃO AQUI
                                    TextEntry::make('description')
                                        ->label('Detalhes')
                                        ->markdown()
                                        ->prose() // Melhora a tipografia do texto
                                        ->columnSpanFull() // Ocupa a linha toda
                                        ->color('gray'),

                                    TextEntry::make('assignee.name')
                                        ->label('Responsável')
                                        ->icon('heroicon-m-user-circle')
                                        ->size(TextEntry\TextEntrySize::Small)
                                        ->separator(','),
                                ])
                        ]),

                    // DIREITA: CHANGELOGS COM DESCRIÇÃO
                    Section::make('Changelog (Release Notes)')
                        ->icon('heroicon-o-clock')
                        ->schema([
                            RepeatableEntry::make('changelogs')
                                ->label('')
                                ->schema([
                                    Grid::make(2)->schema([
                                        TextEntry::make('version')
                                            ->weight('bold')
                                            ->icon('heroicon-m-tag'),
                                            
                                        TextEntry::make('deploy_date')
                                            ->date('d/m/Y')
                                            ->alignRight(),
                                    ]),

                                    // NOVA DESCRIÇÃO AQUI
                                    TextEntry::make('description')
                                        ->label('O que mudou?')
                                        ->placeholder('Sem notas de versão.')
                                        ->columnSpanFull()
                                        ->size(TextEntry\TextEntrySize::Small)
                                        ->color('gray'),
                                    
                                    TextEntry::make('status')
                                        ->badge()
                                        ->colors([
                                            'gray' => 'pending',
                                            'success' => 'deployed',
                                            'danger' => 'rollback',
                                        ]),
                                ])
                        ]),
                ]),
        ]);
}
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Projeto')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('squad.name')
                    ->label('Squad')
                    ->sortable()
                    ->badge()
                    ->color('success'),

                Tables\Columns\TextColumn::make('stakeholder_name')
                    ->label('Stakeholder'),

                Tables\Columns\TextColumn::make('users_count')
                    ->counts('users')
                    ->label('Equipe')
                    ->badge(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('squad_id')
                    ->relationship('squad', 'name')
                    ->label('Filtrar por Squad'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(), // <--- ADICIONEI O BOTÃO DE VISUALIZAR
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'view' => Pages\ViewProject::route('/{record}'), // <--- ADICIONEI A ROTA DA PÁGINA DE VISUALIZAÇÃO
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
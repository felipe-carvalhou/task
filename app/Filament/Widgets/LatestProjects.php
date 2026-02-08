<?php

namespace App\Filament\Widgets;

use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use App\Models\Project;

// --- ESTAS LINHAS ESTAVAM FALTANDO: ---
use Filament\Infolists\Infolist; 
use App\Filament\Resources\ProjectResource;
// --------------------------------------

class LatestProjects extends BaseWidget
{
    protected static ?int $sort = 2; 
    protected int | string | array $columnSpan = 'full'; 

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Project::query()->latest()->limit(5)
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Projeto Recente')
                    ->weight('bold'),
                
                Tables\Columns\TextColumn::make('squad.name')
                    ->badge()
                    ->color('gray'),
                    
                Tables\Columns\TextColumn::make('stakeholder_name'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->label('Open')
                    ->button()
                    // Agora o PHP sabe o que é "Infolist" porque importamos lá em cima
                    ->infolist(fn (Infolist $infolist) => ProjectResource::infolist($infolist)),
            ]);
    }
}
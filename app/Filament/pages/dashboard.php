<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Actions\Action;
use App\Filament\Resources\ProjectResource;
use App\Filament\Resources\SquadResource;

class Dashboard extends BaseDashboard
{
    // Título da aba do navegador
    protected static ?string $title = 'Dashboard';

    // Adiciona os botões no topo (Header)
    protected function getHeaderActions(): array
    {
        return [
            Action::make('create_project')
                ->label('Novo Projeto')
                ->url(ProjectResource::getUrl('create'))
                ->color('primary')
                ->icon('heroicon-o-plus'),

            Action::make('create_squad')
                ->label('Novo Squad')
                ->url(SquadResource::getUrl('create'))
                ->color('gray')
                ->icon('heroicon-o-building-office'),
        ];
    }
}
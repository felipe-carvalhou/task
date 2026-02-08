<?php

namespace App\Filament\Resources\SquadResource\Pages;

use App\Filament\Resources\SquadResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListSquads extends ListRecords
{
    protected static string $resource = SquadResource::class;

    protected function getHeaderActions(): array
{
    return [
        Actions\CreateAction::make()
            ->modalHeading('Novo Squad') // Abre janela em vez de mudar de página
            ->createAnother(false), // Opcional: tira o botão de criar outro se quiser
    ];
}

}
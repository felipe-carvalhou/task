<?php

namespace App\Filament\Resources\SquadResource\Pages;

use App\Filament\Resources\SquadResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSquad extends CreateRecord
{
    protected static string $resource = SquadResource::class;

    // ADICIONE ESTA FUNÇÃO:
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
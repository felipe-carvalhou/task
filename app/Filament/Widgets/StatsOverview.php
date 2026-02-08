<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\HtmlString;

class StatsOverview extends BaseWidget
{
    protected static ?string $pollingInterval = '15s';

    protected function getStats(): array
    {
        return [
            // CARD 1: SQUADS
            Stat::make('Squads', \App\Models\Squad::count())
                // Truque: Injetamos o CSS (Style) direto aqui na descrição do primeiro card
                ->description(new HtmlString('
                    <style>
                        /* Animação do LED piscando */
                        @keyframes led-pulse {
                            0% { box-shadow: 0 0 0 0 rgba(74, 222, 128, 0.7); }
                            70% { box-shadow: 0 0 0 6px rgba(74, 222, 128, 0); }
                            100% { box-shadow: 0 0 0 0 rgba(74, 222, 128, 0); }
                        }
                        .led-dot {
                            width: 10px; height: 10px;
                            background-color: #4ade80;
                            border-radius: 50%;
                            display: inline-block;
                            animation: led-pulse 2s infinite;
                            margin-right: 8px;
                        }
                        /* Efeito de Hover no Card */
                        .fi-wi-stats-overview-stat {
                            transition: transform 0.3s ease, box-shadow 0.3s ease;
                        }
                        .fi-wi-stats-overview-stat:hover {
                            transform: scale(1.05);
                            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3);
                            z-index: 10;
                            cursor: pointer;
                            border-color: #4ade80; /* Borda verde ao passar o mouse */
                        }
                    </style>
                    <div class="flex items-center">
                        <span class="led-dot"></span>
                        <span class="text-gray-500 font-medium">Sistema Operante</span>
                    </div>
                '))
                ->chart([7, 2, 10, 3, 15, 4, 17])
                ->color('warning'),

            // CARD 2: PROJETOS
            Stat::make('Projetos', \App\Models\Project::count())
                ->description(new HtmlString('
                    <div class="flex items-center">
                        <span class="led-dot"></span>
                        <span class="text-gray-500 font-medium">Em Desenvolvimento</span>
                    </div>
                '))
                ->chart([15, 4, 10, 2, 12, 4, 12])
                ->color('primary'),

                

            // CARD 3: USUÁRIOS
            Stat::make('Usuários', \App\Models\User::count())
                ->description(new HtmlString('
                    <div class="flex items-center">
                        <span class="led-dot"></span>
                        <span class="text-gray-500 font-medium">Devs Ativos</span>
                    </div>
                '))
                ->chart([3, 5, 8, 12, 6, 9, 15])
                ->color('success'),
        ];
    }
}
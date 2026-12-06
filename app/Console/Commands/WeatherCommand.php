<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

#[Signature('weather:show')]
#[Description('Command description')]
class WeatherCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $response = Http::get('https://api.open-meteo.com/v1/forecast?latitude=56.63&longitude=47.89&daily=temperature_2m_min,temperature_2m_max&timezone=auto&forecast_days=7');

        foreach ($response['daily']['time'] as $i => $date) {
            $min = $response["daily"]["temperature_2m_min"][$i];
            $max = $response["daily"]["temperature_2m_max"][$i];
            echo "Йошкар-Ола, $date: от $min до $max °C \n";
        }
    }
}

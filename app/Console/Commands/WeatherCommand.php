<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('weather:show')]
#[Description('Command description')]
class WeatherCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('command is work');
    }
}

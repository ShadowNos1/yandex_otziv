<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SyncYandexReviews extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sync:yandex-reviews';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $this->info('Начинаю синхронизацию отзывов...');
    
        $parser = new \App\Services\YandexParser();
        $result = $parser->parse();
    
        $this->info($result);
    }
}

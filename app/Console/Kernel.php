<?php

  

namespace App\Console;

  

use Illuminate\Console\Scheduling\Schedule;

use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

  

class Kernel extends ConsoleKernel

{

    /**

     * Define the application's command schedule.

     */

protected function schedule(Schedule $schedule): void
{
    // Yeh command rozana raat 12:00 baje chalegi
    // Phir aapke command ka code khud check karega ke aaj Daily/Weekly/Monthly mein se kya banna hai
    $schedule->command('subscriptions:generate-sales')->dailyAt('00:00');
}
  

    /**

     * Register the commands for the application.

     */

    protected function commands(): void

    {

        $this->load(__DIR__.'/Commands');

  

        require base_path('routes/console.php');

    }

}
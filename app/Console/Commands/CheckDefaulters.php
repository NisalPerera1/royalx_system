<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class CheckDefaulters extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-defaulters';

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
    $loans = Loan::whereIn('loan_status', ['ONGOING','DISBURSED'])->get();

    foreach ($loans as $loan) {
        $loan->checkDefaulterStatus();
    }

    $this->info('Defaulter check completed.');
}

}

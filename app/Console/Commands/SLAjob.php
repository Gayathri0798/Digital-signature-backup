<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\TicketController;

class SLAjob extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sla:job';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Job to check if SLA has breached';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle()
    {	
		// Below works but statically. Can't use this-> create object when needed

		$run_status	 = TicketController::slaCheck();
								
        DB::table('sla_job')->insert(['run_status' => $run_status]);										
				
    }
}

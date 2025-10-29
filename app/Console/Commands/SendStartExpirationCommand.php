<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Models\Sprint;
use Illuminate\Support\Facades\Notification;
use App\Notifications\StartExpirationSprint;
use App\Models\User;

class SendStartExpirationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-start-expiration-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send Sprint Expiration';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        //
        $today = Carbon::now()->format('Y-m-d');
        $expired_sprint = Sprint::where('expiration_date', '=', $today)->get();

        $user = User::all();

        foreach ($expired_sprint as $expired) {
            Notification::send($user, new StartExpirationSprint($expired));
        }
    }
}

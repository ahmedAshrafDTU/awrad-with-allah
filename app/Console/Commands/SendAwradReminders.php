<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class SendAwradReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:send-awrad-reminders';

    protected $description = 'Send daily Awrad reminders to users';

    public function handle()
    {
        // TODO: Implement SMTP/Email logic for reminders later
        $this->info('Awrad reminders logic will go here.');
    }

}

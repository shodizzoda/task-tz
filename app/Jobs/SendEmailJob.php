<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\ApplicationCreated;
use App\Models\Application;

class SendEmailJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public Application $application)
    {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $manager = User::first();
        Mail::to($manager)->send(new ApplicationCreated($this->application));
    }
}

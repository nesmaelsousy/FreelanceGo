<?php

namespace App\Listeners;

use App\Events\MessageSent;
use App\Jobs\SendBulkMessageJob;
use App\Mail\TextCreatedMail;
use App\Models\Freelancer;
use App\Models\User;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendMessage
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(MessageSent $event): void
    {
        SendBulkMessageJob::dispatch($event->message, $event->message->type)
        ->onQueue('messages');

    }
}

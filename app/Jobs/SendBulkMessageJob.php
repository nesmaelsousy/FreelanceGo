<?php

namespace App\Jobs;

use App\Mail\TextCreatedMail;
use App\Models\Freelancer;
use App\Models\TextMail;
use App\Models\User;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendBulkMessageJob implements ShouldQueue
{
    use Queueable, Dispatchable,SerializesModels;

    /**
     * Create a new job instance.
     */
    public $message;
    public $type;

    public function __construct(TextMail $message, $type)
    {
        $this->message = $message;
        $this->type = $type;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if ($this->type === 'client') {
            $recipients = User::all();
        } else {
            $recipients = Freelancer::all();
        }

        foreach ($recipients as $recipient) {
            try {
                Mail::to($recipient->email)->send(new TextCreatedMail($this->message));
            } catch (\Exception $e) {
                Log::error("Mail Error: " . $e->getMessage());

            }
        }
    }
}

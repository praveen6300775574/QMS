<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class ApprovalApprovedJob implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(public $requestId){}

    public function handle()
    {
        Log::info("Request {$this->requestId} was approved");
    }
}

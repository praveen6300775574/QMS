<?php

namespace Tests\Feature;

use App\Models\ApprovalRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ApprovalTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_approver_gets_403()
    {
        $user = User::factory()->create([
            'is_approver'=>false
        ]);

        $this->actingAs($user);

        $req = ApprovalRequest::create([
            'user_id'=>$user->id,
            'title'=>'test'
        ]);

        $this->post("/api/approval/$req->id/approve")
            ->assertStatus(403);
    }

    
    public function test_job_dispatched_on_approve()
    {
        Queue::fake();

        $user = User::factory()->create([
            'is_approver'=>true
        ]);

        $this->actingAs($user);

        $req = ApprovalRequest::create([
            'user_id'=>$user->id,
            'title'=>'test'
        ]);

        $this->post("/api/approval/$req->id/approve");

        Queue::assertPushed(
            \App\Jobs\ApprovalApprovedJob::class
        );
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\ApprovalRequest;
use App\Jobs\ApprovalApprovedJob;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{

   public function store(Request $request)
{
    $request->validate([
        'title' => 'required'
    ]);

    return ApprovalRequest::create([
    'user_id'   => 1,
    'title'     => $request->title,
    'status'    => 'pending',
    'action_by' => 1,
    'action_at' => now()
]);
}

    public function approve($id)
{
    $req = ApprovalRequest::findOrFail($id);

    $req->update([
        'status' => 'approved',
        'action_by' => 1,
        'action_at' => now()
    ]);

    \App\Jobs\ApprovalApprovedJob::dispatch($req->id);

    return response()->json([
        'message' => 'approved'
    ]);
}

   public function reject($id)
{
    $req = ApprovalRequest::findOrFail($id);

    $req->update([
        'status' => 'rejected',
        'action_by' => 1,
        'action_at' => now()
    ]);

    return response()->json([
        'message' => 'rejected'
    ]);
}
}

<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProjectMessage;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use App\Helpers\AuditLogger;
use Illuminate\Contracts\Encryption\DecryptException;

class DiscussionController extends Controller
{
    public function index(Request $request)
    {
        $users = User::where('id', '!=', Auth::id())->get();
        return view('superadmin.discussion.index', compact('users'));
    }

    public function messages($encryptedId)
    {
        try {
            $userId = Crypt::decrypt($encryptedId);
            $chatUser = User::findOrFail($userId);
        } catch (DecryptException $e) {
            abort(403, 'Invalid Task ID');
        }

        $messages = ProjectMessage::where(function ($query) use ($userId) {
            $query->where('sender_id', Auth::id())->where('receiver_id', $userId);
        })
            ->orWhere(function ($query) use ($userId) {
                $query->where('sender_id', $userId)->where('receiver_id', Auth::id());
            })
            ->orderBy('created_at', 'asc')
            ->get();

        return view('superadmin.discussion.message', compact('chatUser', 'messages'));
    }

    public function sendMessage(Request $request, $userId)
    {
        $request->validate([
            'message' => 'nullable|string',
            'file_path' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('file_path')) {
            $image = $request->file('file_path');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $imagePath = $image->storeAs('discussion', $imageName, 'public');
        }

        $user = User::findOrFail($userId);

        if ($user->status !== 'live') {
            return back()->withErrors(['message' => 'User is not active.']);
        }

        $message = ProjectMessage::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $userId,
            'message' => $request->message,
            'file_path' => $imagePath,
        ]);

        AuditLogger::log_activity('Create', 'Discussion Message', $message->id, null, json_encode($message->toArray()),);

        return back()->with('success', 'Message added successfully.');
    }
}

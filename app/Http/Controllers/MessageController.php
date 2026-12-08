<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function store(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);
        Message::create([...$data, 'sender_id' => $request->user()->id, 'recipient_id' => $user->id]);

        return to_route('users.show', $user)->with('success', 'Đã gửi lời nhắn.');
    }

    public function edit(Request $request, Message $message): View
    {
        abort_unless($message->sender_id === $request->user()->id, 403);

        return view('messages.edit', compact('message'));
    }

    public function update(Request $request, Message $message): RedirectResponse
    {
        abort_unless($message->sender_id === $request->user()->id, 403);
        $message->update($request->validate(['body' => ['required', 'string', 'max:2000']]));

        return to_route('users.show', $message->recipient_id)->with('success', 'Đã sửa lời nhắn.');
    }

    public function destroy(Request $request, Message $message): RedirectResponse
    {
        abort_unless($message->sender_id === $request->user()->id, 403);
        $recipient = $message->recipient_id;
        $message->delete();

        return to_route('users.show', $recipient)->with('success', 'Đã xóa lời nhắn.');
    }
}

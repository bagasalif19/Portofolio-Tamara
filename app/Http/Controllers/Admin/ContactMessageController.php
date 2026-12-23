<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    /**
     * Display the contact messages inbox.
     */
    public function index(): View
    {
        $messages = ContactMessage::latest()->paginate(15);
        $unreadCount = ContactMessage::where('is_read', false)->count();

        return view('admin.messages', compact('messages', 'unreadCount'));
    }

    /**
     * Toggle the read status of a contact message.
     */
    public function toggleRead(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->update([
            'is_read' => ! $contactMessage->is_read,
        ]);

        return redirect()
            ->route('admin.messages.index')
            ->with('success', $contactMessage->is_read ? 'Message marked as read.' : 'Message marked as unread.');
    }

    /**
     * Delete a contact message.
     */
    public function destroy(ContactMessage $contactMessage): RedirectResponse
    {
        $contactMessage->delete();

        return redirect()
            ->route('admin.messages.index')
            ->with('success', 'Message deleted successfully.');
    }
}

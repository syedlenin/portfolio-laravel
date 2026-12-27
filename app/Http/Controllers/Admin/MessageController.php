<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $query = ContactMessage::latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $messages = $query->paginate(20);
        $counts = [
            'all'      => ContactMessage::count(),
            'unread'   => ContactMessage::where('status', 'unread')->count(),
            'read'     => ContactMessage::where('status', 'read')->count(),
            'replied'  => ContactMessage::where('status', 'replied')->count(),
            'archived' => ContactMessage::where('status', 'archived')->count(),
        ];

        return view('admin.messages.index', compact('messages', 'counts'));
    }

    public function show(ContactMessage $message)
    {
        if ($message->isUnread()) {
            $message->markAsRead();
        }
        return view('admin.messages.show', compact('message'));
    }

    public function updateStatus(Request $request, ContactMessage $message)
    {
        $request->validate(['status' => 'required|in:unread,read,replied,archived']);
        $message->update(['status' => $request->status]);
        return back()->with('success', 'Status updated!');
    }

    public function addNote(Request $request, ContactMessage $message)
    {
        $request->validate(['admin_notes' => 'nullable|string|max:1000']);
        $message->update(['admin_notes' => $request->admin_notes]);
        return back()->with('success', 'Note saved!');
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return redirect()->route('admin.messages.index')->with('success', 'Message deleted!');
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,archive,mark_read',
            'ids'    => 'required|array',
        ]);

        $query = ContactMessage::whereIn('id', $request->ids);

        match ($request->action) {
            'delete'    => $query->delete(),
            'archive'   => $query->update(['status' => 'archived']),
            'mark_read' => $query->update(['status' => 'read', 'read_at' => now()]),
        };

        return back()->with('success', 'Bulk action completed!');
    }
}

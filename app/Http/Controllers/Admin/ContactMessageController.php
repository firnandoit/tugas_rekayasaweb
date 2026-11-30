<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    public function index(Request $request): View
    {
        $messages = ContactMessage::query()
            ->when($request->input('q'), function ($query, $term) {
                $query->where(fn ($inner) => $inner->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhere('subject', 'like', "%{$term}%"));
            })
            ->when($request->input('status') === 'unread', fn ($query) => $query->where('is_read', false))
            ->when($request->input('status') === 'read', fn ($query) => $query->where('is_read', true))
            ->latest()
            ->paginate(10)
            ->appends($request->except(['partial', 'page']));

        if ($request->boolean('partial')) {
            return view('admin.messages.table', compact('messages'));
        }

        return view('admin.messages.index', compact('messages'));
    }

    public function show(ContactMessage $message): View
    {
        $message->update(['is_read' => true]);

        return view('admin.messages.show', compact('message'));
    }

    public function destroy(ContactMessage $message): JsonResponse
    {
        $message->delete();

        return response()->json(['message' => 'Pesan berhasil dihapus.']);
    }
}

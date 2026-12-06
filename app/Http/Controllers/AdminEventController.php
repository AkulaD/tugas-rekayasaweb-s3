<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class AdminEventController extends Controller
{
    public function index(Request $request)
    {
        $query = Event::query();

        if ($request->filled('search')) {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $events = $query->orderBy('tanggal_event', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.page.event', compact('events'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'tanggal_event' => ['required', 'date'],
            'type' => ['required', 'in:event,news'],
            'link' => ['required', 'url', 'max:255'],
        ], [
            'nama.required' => 'Title is required.',
            'tanggal_event.required' => 'Event / News date is required.',
            'tanggal_event.date' => 'Event / News date must be a valid date.',
            'type.required' => 'Category type is required.',
            'type.in' => 'Category type must be Event or News.',
            'link.required' => 'Link URL is required.',
            'link.url' => 'Link must be a valid URL (example: https://example.com).',
        ]);

        Event::create($validated);

        return redirect()->route('admin.events.index')->with('success', 'New event / news added successfully.');
    }

    public function update(Request $request, $id)
    {
        $event = Event::findOrFail($id);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'tanggal_event' => ['required', 'date'],
            'type' => ['required', 'in:event,news'],
            'link' => ['required', 'url', 'max:255'],
        ], [
            'nama.required' => 'Title is required.',
            'tanggal_event.required' => 'Event / News date is required.',
            'tanggal_event.date' => 'Event / News date must be a valid date.',
            'type.required' => 'Category type is required.',
            'type.in' => 'Category type must be Event or News.',
            'link.required' => 'Link URL is required.',
            'link.url' => 'Link must be a valid URL (example: https://example.com).',
        ]);

        $event->update($validated);

        return redirect()->route('admin.events.index')->with('success', 'Event / news updated successfully.');
    }

    public function destroy($id)
    {
        $event = Event::findOrFail($id);
        $event->delete();

        return redirect()->route('admin.events.index')->with('success', 'Event / news deleted successfully.');
    }
}
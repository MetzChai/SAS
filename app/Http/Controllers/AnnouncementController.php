<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AnnouncementController extends Controller
{
    public function home(Request $request)
    {
        $latest = Announcement::latestFirst()->first();

        $recent = Announcement::latestFirst()
            ->when($latest, fn ($q) => $q->where('id', '!=', $latest->id))
            ->limit(3)
            ->get();

        return view('home', compact('latest', 'recent'));
    }

    public function index(Request $request)
    {
        $announcements = Announcement::query()
            ->search($request->input('q'))
            ->category($request->input('category'))
            ->latestFirst()
            ->paginate(9)
            ->withQueryString();

        $latest = Announcement::latestFirst()->first();

        return view('announcements.index', compact('announcements', 'latest'));
    }

    public function show(Announcement $announcement)
    {
        return view('announcements.show', compact('announcement'));
    }

    public function manage()
    {
        $announcements = Announcement::latestFirst()->paginate(10);

        return view('announcements.manage', compact('announcements'));
    }

    public function create()
    {
        return view('announcements.create', [
            'announcement' => new Announcement,
            'categories' => Announcement::CATEGORIES,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateAnnouncement($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('announcements', 'public');
        }

        Announcement::create($validated);

        return redirect()
            ->route('announcements.manage')
            ->with('success', 'Announcement created successfully.');
    }

    public function edit(Announcement $announcement)
    {
        return view('announcements.edit', [
            'announcement' => $announcement,
            'categories' => Announcement::CATEGORIES,
        ]);
    }

    public function update(Request $request, Announcement $announcement)
    {
        $validated = $this->validateAnnouncement($request);

        if ($request->hasFile('image')) {
            if ($announcement->image) {
                Storage::disk('public')->delete($announcement->image);
            }
            $validated['image'] = $request->file('image')->store('announcements', 'public');
        }

        $announcement->update($validated);

        return redirect()
            ->route('announcements.manage')
            ->with('success', 'Announcement updated successfully.');
    }

    public function destroy(Announcement $announcement)
    {
        if ($announcement->image) {
            Storage::disk('public')->delete($announcement->image);
        }

        $announcement->delete();

        return redirect()
            ->route('announcements.manage')
            ->with('success', 'Announcement deleted successfully.');
    }

    private function validateAnnouncement(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'category' => ['required', Rule::in(Announcement::CATEGORIES)],
            'publish_date' => ['required', 'date'],
            'image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
        ]);
    }
}

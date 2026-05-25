<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAnnouncementRequest;
use App\Http\Requests\UpdateAnnouncementRequest;
use App\Models\Announcement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    

    // ─── INDEX – list with search & category filter ───────────────────
    

    public function index(Request $request): View
    {
        $search   = $request->input('search');
        $category = $request->input('category');

        $announcements = Announcement::with('user')
            ->search($search)
            ->byCategory($category)
            ->latestFirst()
            ->paginate(8)
            ->withQueryString();

        // Latest announcement highlight (top banner)
        $latestHighlight = Announcement::where('is_highlighted', true)
            ->latestFirst()
            ->first();

        return view('announcements.index', compact(
            'announcements',
            'latestHighlight',
            'search',
            'category'
        ));
    }

    // ─── SHOW – view single announcement ─────────────────────────────

    public function show(Announcement $announcement): View
    {
        return view('announcements.show', compact('announcement'));
    }

    // ─── CREATE ───────────────────────────────────────────────────────

    public function create(): View
    {
        $categories = Announcement::$categories;

        return view('announcements.create', compact('categories'));
    }

    // ─── STORE ────────────────────────────────────────────────────────

    public function store(StoreAnnouncementRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['user_id']      = auth()->id();
        $data['published_at'] = $data['published_at'] ?? now();

        // If this one is highlighted, remove previous highlights
        if (!empty($data['is_highlighted'])) {
            Announcement::where('is_highlighted', true)->update(['is_highlighted' => false]);
        }

        Announcement::create($data);

        return redirect()->route('announcements.index')
                         ->with('success', 'Announcement created successfully!');
    }

    // ─── EDIT ─────────────────────────────────────────────────────────

    public function edit(Announcement $announcement): View
    {
        $categories = Announcement::$categories;

        return view('announcements.edit', compact('announcement', 'categories'));
    }

    // ─── UPDATE ───────────────────────────────────────────────────────

    public function update(UpdateAnnouncementRequest $request, Announcement $announcement): RedirectResponse
    {
        $data = $request->validated();

        // If this one is highlighted, remove previous highlights
        if (!empty($data['is_highlighted'])) {
            Announcement::where('is_highlighted', true)
                ->where('id', '!=', $announcement->id)
                ->update(['is_highlighted' => false]);
        }

        $announcement->update($data);

        return redirect()->route('announcements.index')
                         ->with('success', 'Announcement updated successfully!');
    }

    // ─── DESTROY (soft delete) ────────────────────────────────────────

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()->route('announcements.index')
                         ->with('success', 'Announcement deleted successfully!');
    }

    // ─── ARCHIVED (extra feature: trash / restore) ────────────────────

    public function archived(): View
    {
        $announcements = Announcement::onlyTrashed()
            ->with('user')
            ->latestFirst()
            ->paginate(10);

        return view('announcements.archived', compact('announcements'));
    }

    public function restore(int $id): RedirectResponse
    {
        Announcement::withTrashed()->findOrFail($id)->restore();

        return redirect()->route('announcements.archived')
                         ->with('success', 'Announcement restored successfully!');
    }

    public function forceDelete(int $id): RedirectResponse
    {
        Announcement::withTrashed()->findOrFail($id)->forceDelete();

        return redirect()->route('announcements.archived')
                         ->with('success', 'Announcement permanently deleted!');
    }
}

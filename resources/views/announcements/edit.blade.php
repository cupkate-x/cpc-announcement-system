@extends('layouts.app')
@section('title', 'Edit Announcement – AnnouncePro')

@section('content')
@if(auth()->user()->role === 'admin')
<div class="page-header">
    <div>
        <a href="{{ route('announcements.show', $announcement) }}" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Announcement
        </a>
        <h1 class="page-title"><i class="fa-solid fa-pen-to-square"></i> Edit Announcement</h1>
        <p class="page-subtitle">Update the details of this announcement.</p>
    </div>
</div>

<div class="form-layout">
    <div class="form-card">
        @include('announcements._form', [
            'announcement' => $announcement,
            'categories'   => $categories,
            'formAction'   => route('announcements.update', $announcement),
            'formMethod'   => 'PUT',
            'submitLabel'  => 'Save Changes',
        ])
    </div>

    <aside class="form-sidebar">
        <div class="sidebar-card">
            <h3><i class="fa-solid fa-circle-info"></i> Current Details</h3>
            <ul class="detail-list">
                <li>
                    <span>Category</span>
                    <span class="badge {{ $announcement->categoryBadgeClass }}">{{ $announcement->category }}</span>
                </li>
                <li>
                    <span>Created</span>
                    <strong>{{ $announcement->created_at->format('M d, Y') }}</strong>
                </li>
                <li>
                    <span>Last Updated</span>
                    <strong>{{ $announcement->updated_at->diffForHumans() }}</strong>
                </li>
                <li>
                    <span>Highlighted</span>
                    @if($announcement->is_highlighted)
                        <span class="text-highlight"><i class="fa-solid fa-star"></i> Yes</span>
                    @else
                        <span class="text-muted">No</span>
                    @endif
                </li>
            </ul>
        </div>

        <div class="sidebar-card">
            <h3><i class="fa-solid fa-triangle-exclamation"></i> Danger Zone</h3>
            <p style="font-size:.85rem;color:var(--text-muted);margin-bottom:.75rem">
                Deleting this announcement will move it to the archive. You can restore it later.
            </p>
            <form method="POST" action="{{ route('announcements.destroy', $announcement) }}"
                  onsubmit="return confirm('Delete this announcement?')">
                @csrf @method('DELETE')
                <button type="submit" class="btn btn-danger btn-full">
                    <i class="fa-solid fa-trash"></i> Delete Announcement
                </button>
            </form>
        </div>
    </aside>
</div>
@endif
@endsection

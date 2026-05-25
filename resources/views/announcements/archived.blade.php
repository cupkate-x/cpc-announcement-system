@extends('layouts.app')
@section('title', 'Archived Announcements – AnnouncePro')

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('announcements.index') }}" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Announcements
        </a>
        <h1 class="page-title"><i class="fa-solid fa-box-archive"></i> Archived Announcements</h1>
        <p class="page-subtitle">{{ $announcements->total() }} deleted announcement{{ $announcements->total() !== 1 ? 's' : '' }}. You can restore or permanently delete them here.</p>
    </div>
</div>

@if($announcements->isEmpty())
    <div class="empty-state large">
        <i class="fa-solid fa-box-archive"></i>
        <h3>No archived announcements</h3>
        <p>Nothing has been deleted yet.</p>
        <a href="{{ route('announcements.index') }}" class="btn btn-primary">View Active Posts</a>
    </div>
@else
    <div class="archived-list">
        @foreach($announcements as $item)
        <div class="archived-item">
            <div class="archived-info">
                <span class="badge {{ $item->categoryBadgeClass }}">{{ $item->category }}</span>
                <h3 class="archived-title">{{ $item->title }}</h3>
                <p class="archived-meta">
                    <i class="fa-solid fa-user-circle"></i> {{ $item->user->name }}
                    &nbsp;·&nbsp;
                    <i class="fa-regular fa-calendar-xmark"></i> Deleted {{ $item->deleted_at->diffForHumans() }}
                </p>
            </div>

            <div class="archived-actions">
                {{-- Restore --}}
                <form method="POST" action="{{ route('announcements.restore', $item->id) }}">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn btn-outline btn-sm">
                        <i class="fa-solid fa-rotate-left"></i> Restore
                    </button>
                </form>

                {{-- Permanent Delete --}}
                <form method="POST" action="{{ route('announcements.force-delete', $item->id) }}"
                      onsubmit="return confirm('Permanently delete this? This cannot be undone.')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fa-solid fa-trash"></i> Delete Forever
                    </button>
                </form>
            </div>
        </div>
        @endforeach
    </div>

    <div class="pagination-wrap">
        {{ $announcements->links() }}
    </div>
@endif
@endsection

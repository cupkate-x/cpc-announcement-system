@extends('layouts.app')
@section('title', $announcement->title . ' – AnnouncePro')

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('announcements.index') }}" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Announcements
        </a>
        <h1 class="page-title">{{ $announcement->title }}</h1>
    </div>
    <div class="header-actions">
        @if(auth()->user()->role === 'admin')

<a href="{{ route('announcements.edit', $announcement) }}"
   class="btn btn-outline">
    <i class="fa-solid fa-pen-to-square"></i> Edit
</a>

<form method="POST"
      action="{{ route('announcements.destroy', $announcement) }}"
      style="display:inline">
    @csrf
    @method('DELETE')

    <button type="submit"
            class="btn btn-danger">
        <i class="fa-solid fa-trash"></i> Delete
    </button>
</form>

@endif
    </div>
</div>

<div class="show-layout">
    {{-- ── Main Content ─────────────────────────────────────────────── --}}
    <article class="show-card">
        @if($announcement->is_highlighted)
            <div class="show-highlight-banner">
                <i class="fa-solid fa-star"></i> This is a highlighted announcement
            </div>
        @endif

        <div class="show-meta">
            <span class="badge {{ $announcement->categoryBadgeClass }}">
                @if($announcement->category === 'Event') <i class="fa-solid fa-calendar-days"></i>
                @elseif($announcement->category === 'News') <i class="fa-solid fa-newspaper"></i>
                @else <i class="fa-solid fa-bell"></i>
                @endif
                {{ $announcement->category }}
            </span>

            <span class="meta-item">
                <i class="fa-solid fa-user-circle"></i>
                Posted by <strong>{{ $announcement->user->name }}</strong>
            </span>
            <span class="meta-item">
                <i class="fa-regular fa-calendar"></i>
                {{ $announcement->created_at->format('F d, Y \a\t g:i A') }}
            </span>
            @if($announcement->updated_at->ne($announcement->created_at))
                <span class="meta-item meta-muted">
                    <i class="fa-regular fa-pen-to-square"></i>
                    Updated {{ $announcement->updated_at->diffForHumans() }}
                </span>
            @endif
        </div>

        <div class="show-content">
            {!! nl2br(e($announcement->content)) !!}
        </div>
    </article>

    {{-- ── Sidebar ──────────────────────────────────────────────────── --}}
    <aside class="show-sidebar">
        <div class="sidebar-card">
            <h3><i class="fa-solid fa-circle-info"></i> Details</h3>
            <ul class="detail-list">
                <li>
                    <span>Category</span>
                    <span class="badge {{ $announcement->categoryBadgeClass }}">{{ $announcement->category }}</span>
                </li>
                <li>
                    <span>Author</span>
                    <strong>{{ $announcement->user->name }}</strong>
                </li>
                <li>
                    <span>Published</span>
                    <strong>{{ $announcement->published_at ? $announcement->published_at->format('M d, Y') : 'Immediately' }}</strong>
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
@if(auth()->user()->role === 'admin')
        <div class="sidebar-card">
            
            <h3><i class="fa-solid fa-bolt"></i> Actions</h3>
            <div class="sidebar-actions">
                <a href="{{ route('announcements.edit', $announcement) }}" class="btn btn-primary btn-full">
                    <i class="fa-solid fa-pen-to-square"></i> Edit Announcement
                </a>
                <a href="{{ route('announcements.create') }}" class="btn btn-outline btn-full">
                    <i class="fa-solid fa-plus"></i> New Announcement
                </a>
                <form method="POST" action="{{ route('announcements.destroy', $announcement) }}"
                      onsubmit="return confirm('Delete this announcement?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-full">
                        <i class="fa-solid fa-trash"></i> Delete
                    </button>
                </form>
                @endif
            </div>
        </div>
    </aside>
</div>
@endsection

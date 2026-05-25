@extends('layouts.app')
@section('title', 'Announcements – AnnouncePro')

@section('content')

{{-- ── Highlighted Banner ───────────────────────────────────────────────────── --}}
@if($latestHighlight && !$search && !$category)
<div class="highlight-banner">
    <div class="highlight-banner-inner">
        <span class="highlight-banner-tag"><i class="fa-solid fa-star"></i> Featured</span>
        <div class="highlight-banner-body">
            <span class="badge {{ $latestHighlight->categoryBadgeClass }}">{{ $latestHighlight->category }}</span>
            <a href="{{ route('announcements.show', $latestHighlight) }}" class="highlight-banner-title">
                {{ $latestHighlight->title }}
            </a>
            <p>{{ $latestHighlight->excerpt }}</p>
        </div>
        <a href="{{ route('announcements.show', $latestHighlight) }}" class="btn btn-sm btn-white">
            Read <i class="fa-solid fa-arrow-right"></i>
        </a>
    </div>
</div>
@endif

{{-- ── Page Header ──────────────────────────────────────────────────────────── --}}
<div class="page-header">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-newspaper"></i> Announcements</h1>
        <p class="page-subtitle">
            {{ $announcements->total() }} announcement{{ $announcements->total() !== 1 ? 's' : '' }}
            @if($search) for "<strong>{{ $search }}</strong>" @endif
            @if($category) in <strong>{{ $category }}</strong> @endif
        </p>
    </div>
    @if(auth()->user()->role === 'admin')
    <a href="{{ route('announcements.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> New Announcement
    </a>
    
    @endif
</div>

{{-- ── Search & Filter Bar ──────────────────────────────────────────────────── --}}
<form method="GET" action="{{ route('announcements.index') }}" class="search-bar">
    <div class="search-input-wrap">
        <i class="fa-solid fa-magnifying-glass"></i>
        <input
            type="text"
            name="search"
            placeholder="Search by title or content…"
            value="{{ $search }}"
            class="search-input"
        />
    </div>

    <div class="filter-group">
        @foreach(\App\Models\Announcement::$categories as $cat)
            <a href="{{ route('announcements.index', array_merge(request()->only('search'), ['category' => $cat])) }}"
               class="filter-chip {{ $category === $cat ? 'active' : '' }} chip-{{ strtolower($cat) }}">
                @if($cat === 'Event') <i class="fa-solid fa-calendar-days"></i>
                @elseif($cat === 'News') <i class="fa-solid fa-newspaper"></i>
                @else <i class="fa-solid fa-bell"></i>
                @endif
                {{ $cat }}
            </a>
        @endforeach
    </div>

    <div class="search-actions">
        <button type="submit" class="btn btn-primary btn-sm">
            <i class="fa-solid fa-magnifying-glass"></i> Search
        </button>
        @if($search || $category)
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('announcements.index') }}" class="btn btn-outline btn-sm">
                <i class="fa-solid fa-xmark"></i> Clear
            </a>
        @endif
        @endif
    </div>
</form>

{{-- ── Announcements Grid ───────────────────────────────────────────────────── --}}
@if($announcements->isEmpty())
    <div class="empty-state large">
        <i class="fa-regular fa-folder-open"></i>
        <h3>No announcements found</h3>
        
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('announcements.create') }}" class="btn btn-primary">
            <i class="fa-solid fa-plus"></i> Create One
        </a>
        @endif
    </div>
@else
    <div class="announcements-grid">
        @foreach($announcements as $announcement)
        <div class="announcement-card {{ $announcement->is_highlighted ? 'is-highlighted' : '' }}">
            @if($announcement->is_highlighted)
                <div class="card-highlight-ribbon"><i class="fa-solid fa-star"></i></div>
            @endif

            <div class="card-header">
                <span class="badge {{ $announcement->categoryBadgeClass }}">
                    @if($announcement->category === 'Event') <i class="fa-solid fa-calendar-days"></i>
                    @elseif($announcement->category === 'News') <i class="fa-solid fa-newspaper"></i>
                    @else <i class="fa-solid fa-bell"></i>
                    @endif
                    {{ $announcement->category }}
                </span>
                <span class="card-date">{{ $announcement->created_at->format('M d, Y') }}</span>
            </div>

            <h3 class="card-title">
                <a href="{{ route('announcements.show', $announcement) }}">{{ $announcement->title }}</a>
            </h3>

            <p class="card-excerpt">{{ $announcement->excerpt }}</p>

            <div class="card-footer">
                <span class="card-author">
                    <i class="fa-solid fa-user-circle"></i>
                    {{ $announcement->user->name }}
                </span>
                <div class="card-actions">

    {{-- VIEW BUTTON (EVERYONE CAN SEE) --}}
    <a href="{{ route('announcements.show', $announcement) }}"
       class="btn-icon">
        <i class="fa-solid fa-eye"></i>
    </a>

    {{-- ADMIN ONLY --}}
    @if(auth()->user()->role === 'admin')

    <a href="{{ route('announcements.edit', $announcement) }}"
       class="btn-icon">
        <i class="fa-solid fa-pen-to-square"></i>
    </a>

    <form method="POST"
          action="{{ route('announcements.destroy', $announcement) }}"
          style="display:inline">
        @csrf
        @method('DELETE')

        <button type="submit"
                class="btn-icon"
                onclick="return confirm('Delete this announcement?')">
            <i class="fa-solid fa-trash"></i>
        </button>
    </form>

    @endif

</div>
            </div>
        </div>
        @endforeach
    </div>

    {{-- Pagination --}}
    <div class="pagination-wrap">
        {{ $announcements->links() }}
    </div>
@endif
@endsection

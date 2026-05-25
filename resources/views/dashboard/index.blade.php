@extends('layouts.app')
@section('title', 'Dashboard – CPC Announcements')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title"><i class="fa-solid fa-gauge"></i> Dashboard</h1>
        <p class="page-subtitle">Welcome back, {{ Auth::user()->name }}! Here's today's overview.</p>
    </div>
   @if(auth()->user()->role === 'admin')
<a href="{{ route('announcements.create') }}" class="btn btn-primary">
     New Announcement
</a>

@endif
</div>

{{-- ── Stats Cards ──────────────────────────────────────────────────────────── --}}
<div class="stats-grid">
    <div class="stat-card stat-total">
        <div class="stat-icon"><i class="fa-solid fa-layer-group"></i></div>
        <div class="stat-info">
            <span class="stat-number">{{ $stats['total'] }}</span>
            <span class="stat-label">Total Posts</span>
        </div>
    </div>
    <div class="stat-card stat-event">
        <div class="stat-icon"><i class="fa-solid fa-calendar-days"></i></div>
        <div class="stat-info">
            <span class="stat-number">{{ $stats['events'] }}</span>
            <span class="stat-label">Events</span>
        </div>
    </div>
    <div class="stat-card stat-news">
        <div class="stat-icon"><i class="fa-solid fa-newspaper"></i></div>
        <div class="stat-info">
            <span class="stat-number">{{ $stats['news'] }}</span>
            <span class="stat-label">News</span>
        </div>
    </div>
    <div class="stat-card stat-reminder">
        <div class="stat-icon"><i class="fa-solid fa-bell"></i></div>
        <div class="stat-info">
            <span class="stat-number">{{ $stats['reminders'] }}</span>
            <span class="stat-label">Reminders</span>
        </div>
    </div>
    <div class="stat-card stat-highlight">
        <div class="stat-icon"><i class="fa-solid fa-star"></i></div>
        <div class="stat-info">
            <span class="stat-number">{{ $stats['highlighted'] }}</span>
            <span class="stat-label">Highlighted</span>
        </div>
    </div>
   @if(auth()->user()->role === 'admin')
<div class="stat-card stat-mine">
    <div class="stat-icon"><i class="fa-solid fa-user-pen"></i></div>
    <div class="stat-info">
        <span class="stat-number">{{ $stats['my_posts'] }}</span>
        <span class="stat-label">My Posts</span>
    </div>
</div>
@endif
</div>

<div class="dashboard-grid">
    {{-- ── Highlighted Announcement ─────────────────────────────────────── --}}
    @if($highlighted)
    <div class="dashboard-section highlight-section">
        <h2 class="section-title">
            <i class="fa-solid fa-star"></i> Pinned Announcement
        </h2>
        <div class="highlight-card">
            <div class="highlight-badge">
                <i class="fa-solid fa-thumbtack"></i> Highlighted
            </div>
            <span class="badge {{ $highlighted->categoryBadgeClass }}">{{ $highlighted->category }}</span>
            <h3>{{ $highlighted->title }}</h3>
            <p>{{ $highlighted->excerpt }}</p>
            <div class="highlight-meta">
                <span><i class="fa-solid fa-user"></i> {{ $highlighted->user->name }}</span>
                <span><i class="fa-regular fa-clock"></i> {{ $highlighted->created_at->diffForHumans() }}</span>
            </div>
            <a href="{{ route('announcements.show', $highlighted) }}" class="btn btn-sm btn-outline">
                Read More <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
    </div>
    @endif

    {{-- ── Recent Activity ──────────────────────────────────────────────── --}}
    <div class="dashboard-section">
        <div class="section-header">
            <h2 class="section-title">
                <i class="fa-solid fa-clock-rotate-left"></i> Recent Activity
            </h2>
            <a href="{{ route('announcements.index') }}" class="btn btn-sm btn-outline">View All</a>
        </div>

        @if($recentAnnouncements->isEmpty())
            <div class="empty-state">
                <i class="fa-regular fa-folder-open"></i>
                <p>No announcements yet.</p>
            </div>
        @else
            <div class="activity-list">
                @foreach($recentAnnouncements as $item)
                <div class="activity-item">
                    <div class="activity-icon category-{{ strtolower($item->category) }}">
                        @if($item->category === 'Event') <i class="fa-solid fa-calendar-days"></i>
                        @elseif($item->category === 'News') <i class="fa-solid fa-newspaper"></i>
                        @else <i class="fa-solid fa-bell"></i>
                        @endif
                    </div>
                    <div class="activity-content">
                        <a href="{{ route('announcements.show', $item) }}" class="activity-title">
                            {{ Str::limit($item->title, 55) }}
                        </a>
                        <span class="activity-meta">
                            <span class="badge {{ $item->categoryBadgeClass }}">{{ $item->category }}</span>
                            {{ $item->created_at->diffForHumans() }}
                        </span>
                    </div>
                    @if($item->is_highlighted)
                        <i class="fa-solid fa-star text-highlight" title="Highlighted"></i>
                    @endif
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

{{-- ── Quick Actions ────────────────────────────────────────────────────────── --}}
<div class="quick-actions">
    <h2 class="section-title"><i class="fa-solid fa-bolt"></i> Quick Actions</h2>
    <div class="actions-row">
       <a href="{{ route('announcements.index') }}" class="action-card">
    <i class="fa-solid fa-clipboard-list"></i>
    <span>New Announcement</span>
</a>
        <a href="{{ route('announcements.index', ['category' => 'Event']) }}" class="action-card">
            <i class="fa-solid fa-calendar-days"></i>
            <span>Browse Events</span>
        </a>
        <a href="{{ route('announcements.index', ['category' => 'News']) }}" class="action-card">
            <i class="fa-solid fa-newspaper"></i>
            <span>Browse News</span>
        </a>
        <a href="{{ route('announcements.index', ['category' => 'Reminder']) }}" class="action-card">
            <i class="fa-solid fa-bell"></i>
            <span>Browse Reminders</span>
        </a>
      @if(auth()->user()->role === 'admin')
<a href="{{ route('announcements.archived') }}" class="action-card">
    <i class="fa-solid fa-box-archive"></i>
    <span>Archived Posts</span>
</a>
@endif
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'New Announcement – AnnouncePro')

@section('content')
<div class="page-header">
    <div>
        <a href="{{ route('announcements.index') }}" class="back-link">
            <i class="fa-solid fa-arrow-left"></i> Back to Announcements
        </a>
        <h1 class="page-title"><i class="fa-solid fa-plus-circle"></i> New Announcement</h1>
        <p class="page-subtitle">Fill in the details below to create a new announcement.</p>
    </div>
</div>

<div class="form-layout">
    <div class="form-card">
        @include('announcements._form', [
            'announcement' => new \App\Models\Announcement(),
            'categories'   => $categories,
            'formAction'   => route('announcements.store'),
            'formMethod'   => 'POST',
            'submitLabel'  => 'Publish Announcement',
        ])
    </div>

    <aside class="form-sidebar">
        <div class="sidebar-card">
            <h3><i class="fa-solid fa-lightbulb"></i> Tips</h3>
            <ul class="tips-list">
                <li><strong>Title</strong> – Keep it short and descriptive (5–255 chars).</li>
                <li><strong>Category</strong> – Choose Event for scheduled activities, News for updates, Reminder for deadlines.</li>
                <li><strong>Content</strong> – Be clear and include all relevant details.</li>
                <li><strong>Highlight</strong> – Only one announcement can be highlighted at a time; enabling this will unpin the current one.</li>
            </ul>
        </div>
    </aside>
</div>
@endsection

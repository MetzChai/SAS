@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="page-header-bar">
    <div>
        <h1 class="page-title">Admin Dashboard</h1><br>
        <p class="page-subtitle">Overview of announcements and quick actions.</p>
    </div>
</div>

<div class="stats-grid">
    <div class="card stat-card">
        <div class="number">{{ $totalAnnouncements }}</div>
        <div class="label">Total Announcements</div>
    </div>
    <div class="card stat-card">
        <div class="number">{{ $totalCategories }}</div>
        <div class="label">Total Categories</div>
    </div>
    <div class="card stat-card">
        <div class="number">{{ $latestAnnouncement ? $latestAnnouncement->publish_date->format('M d') : '—' }}</div>
        <div class="label">Latest Post Date</div>
    </div>
</div>

<div class="card">
    <h2 style="margin-top:0;">Latest Posted Announcement</h2>
    @if ($latestAnnouncement)
        <p><strong>{{ $latestAnnouncement->title }}</strong></p>
        <p class="meta" style="color:var(--muted);">
            <span class="badge badge-{{ strtolower($latestAnnouncement->category) }}">{{ $latestAnnouncement->category }}</span>
            &middot; {{ $latestAnnouncement->publish_date->format('F j, Y') }}
        </p>
        <p>{{ Str::limit($latestAnnouncement->content, 200) }}</p>
        <a href="{{ route('announcements.edit', $latestAnnouncement) }}" class="btn btn-primary btn-sm">Edit</a>
        <a href="{{ route('announcements.show', $latestAnnouncement) }}" class="btn btn-secondary btn-sm">View Public</a>
    @else
        <p class="empty-state" style="padding:1rem;">No announcements yet. <a href="{{ route('announcements.create') }}">Create one</a>.</p>
    @endif
</div>

<div style="margin-top:1.5rem;display:flex;gap:.75rem;flex-wrap:wrap;">
    <a href="{{ route('announcements.create') }}" class="btn btn-primary">New Announcement</a>
    <a href="{{ route('announcements.manage') }}" class="btn btn-secondary">Manage All</a>
</div>
@endsection

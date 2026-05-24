@extends('layouts.app')

@section('title', 'Home')

@section('content')
@if ($latest)
    <div class="hero-latest card">
        <span class="label">Latest News</span>
        <h2>{{ $latest->title }}</h2>
        <p>{{ Str::limit($latest->content, 160) }}</p>
        <p style="margin-top:1rem;">
            <span class="badge badge-{{ strtolower($latest->category) }}" style="background:rgba(255,255,255,.25);color:#fff;">{{ $latest->category }}</span>
            &middot; {{ $latest->publish_date->format('F j, Y') }}
        </p>
        <a href="{{ route('announcements.show', $latest) }}" class="btn btn-secondary" style="margin-top:1rem;background:#fff;color:var(--primary);">Read More</a>
    </div>
@endif

<h1 class="page-title">Welcome to SAS</h1>
<p class="page-subtitle">Stay updated with school events, news, and reminders.</p>

@if ($recent->isNotEmpty())
    <h2 style="font-size:1.25rem;margin-bottom:1rem;">Recent Announcements</h2>
    <div class="grid-cards">
        @foreach ($recent as $item)
            <div class="card announcement-card card-hover">
                <span class="badge badge-{{ strtolower($item->category) }}">{{ $item->category }}</span>
                <h3><a href="{{ route('announcements.show', $item) }}">{{ $item->title }}</a></h3>
                <div class="meta">{{ $item->publish_date->format('M j, Y') }}</div>
                <p>{{ Str::limit($item->content, 100) }}</p>
                <a href="{{ route('announcements.show', $item) }}" class="btn btn-primary btn-sm">View Details</a>
            </div>
        @endforeach
    </div>
@endif

<p style="margin-top:2rem;">
    <a href="{{ route('announcements.index') }}" class="btn btn-primary">Browse All Announcements</a>
</p>
@endsection

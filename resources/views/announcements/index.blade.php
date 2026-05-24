@extends('layouts.app')

@section('title', 'Announcements')

@section('content')
<h1 class="page-title">Announcements</h1>
<p class="page-subtitle">Search and filter school updates by category.</p>

@if ($latest)
    <div class="hero-latest card" style="margin-bottom:2rem;padding:1.25rem 1.5rem;">
        <span class="label">Latest</span>
        <h2 style="font-size:1.35rem;">{{ $latest->title }}</h2>
        <a href="{{ route('announcements.show', $latest) }}" style="color:#fff;text-decoration:underline;">Read full announcement &rarr;</a>
    </div>
@endif

<form method="GET" action="{{ route('announcements.index') }}" class="search-bar">
    <div class="form-group" style="flex:1;min-width:200px;margin:0;">
        <label for="q">Search by title or keyword</label>
        <input type="text" id="q" name="q" value="{{ request('q') }}" placeholder='e.g. "Exam", "Enrollment"'>
    </div>
    <div class="form-group" style="width:160px;margin:0;">
        <label for="category">Category</label>
        <select id="category" name="category">
            <option value="">All categories</option>
            @foreach (\App\Models\Announcement::CATEGORIES as $cat)
                <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-primary">Search</button>
    @if (request()->hasAny(['q', 'category']))
        <a href="{{ route('announcements.index') }}" class="btn btn-secondary">Clear</a>
    @endif
</form>

<div class="category-filters">
    <a href="{{ route('announcements.index', request()->only('q')) }}" class="{{ !request('category') ? 'active' : '' }}">All</a>
    @foreach (\App\Models\Announcement::CATEGORIES as $cat)
        <a href="{{ route('announcements.index', array_merge(request()->only('q'), ['category' => $cat])) }}"
           class="{{ request('category') === $cat ? 'active' : '' }}">{{ $cat }}</a>
    @endforeach
</div>

@if ($announcements->isEmpty())
    <div class="card empty-state">
        <p>No announcements found. Try a different search or category.</p>
    </div>
@else
    <div class="grid-cards">
        @foreach ($announcements as $announcement)
            <div class="card announcement-card card-hover">
                @if ($announcement->image)
                    <img src="{{ asset('storage/'.$announcement->image) }}" alt="" class="thumb" style="max-height:140px;object-fit:cover;width:100%;">
                @endif
                <span class="badge badge-{{ strtolower($announcement->category) }}">{{ $announcement->category }}</span>
                <h3><a href="{{ route('announcements.show', $announcement) }}">{{ $announcement->title }}</a></h3>
                <div class="meta">{{ $announcement->publish_date->format('F j, Y') }}</div>
                <p>{{ Str::limit($announcement->content, 120) }}</p>
                <a href="{{ route('announcements.show', $announcement) }}" class="btn btn-primary btn-sm">Details</a>
            </div>
        @endforeach
    </div>

    <div class="pagination">
        {{ $announcements->links() }}
    </div>
@endif
@endsection

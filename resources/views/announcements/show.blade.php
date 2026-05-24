@extends('layouts.app')

@section('title', $announcement->title)

@section('content')
<article class="card">
    <span class="badge badge-{{ strtolower($announcement->category) }}">{{ $announcement->category }}</span>
    <h1 class="page-title" style="margin-bottom:.5rem;">{{ $announcement->title }}</h1>
    <p style="color:var(--muted);margin-top:0;">
        Published {{ $announcement->publish_date->format('F j, Y') }}
    </p>

    @if ($announcement->image)
        <img src="{{ asset('storage/'.$announcement->image) }}" alt="{{ $announcement->title }}" class="thumb detail-image">
    @endif

    <div style="white-space:pre-wrap;">{{ $announcement->content }}</div>
</article>

<p style="margin-top:1.5rem;">
    <a href="{{ route('announcements.index') }}" class="btn btn-secondary">&larr; Back to list</a>
    @auth
        <a href="{{ route('announcements.edit', $announcement) }}" class="btn btn-primary">Edit</a>
    @endauth
</p>
@endsection

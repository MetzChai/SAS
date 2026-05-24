@extends('layouts.app')

@section('title', 'Create Announcement')

@section('content')
<div class="form-page-center">
    <div class="form-page-header">
        <h1 class="page-title">Create Announcement</h1>
        <p class="page-subtitle">Fill in the details below to publish a new post.</p>
    </div>

    <div class="card admin-form-card">
        @include('announcements._form', [
            'action' => route('announcements.store'),
            'method' => 'POST',
            'submitLabel' => 'Publish Announcement',
        ])
    </div>

    <p class="form-page-actions">
        <a href="{{ route('announcements.manage') }}" class="btn btn-secondary">&larr; Back</a>
    </p>
</div>
@endsection

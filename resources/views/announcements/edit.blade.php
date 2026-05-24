@extends('layouts.app')

@section('title', 'Edit Announcement')

@section('content')
<div class="form-page-center">
    <div class="form-page-header">
        <h1 class="page-title">Edit Announcement</h1>
        <p class="page-subtitle">Update the announcement details below.</p>
    </div>

    <div class="card admin-form-card">
        @include('announcements._form', [
            'action' => route('announcements.update', $announcement),
            'method' => 'PUT',
            'submitLabel' => 'Save Changes',
        ])
    </div>

    <p class="form-page-actions">
        <a href="{{ route('announcements.manage') }}" class="btn btn-secondary">&larr; Back</a>
    </p>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Manage Announcements')

@section('content')
<div class="page-header-bar">
    <div>
        <h1 class="page-title">Manage Announcements</h1><br>
        <p class="page-subtitle">Edit, publish, or remove school announcements.</p>
    </div>
    <a href="{{ route('announcements.create') }}" class="btn btn-primary">Create Announcement</a>
</div>

<div class="card table-wrap">
    @if ($announcements->isEmpty())
        <p class="empty-state">No announcements yet.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Category</th>
                    <th>Publish Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($announcements as $announcement)
                    <tr>
                        <td>{{ $announcement->title }}</td>
                        <td><span class="badge badge-{{ strtolower($announcement->category) }}">{{ $announcement->category }}</span></td>
                        <td>{{ $announcement->publish_date->format('M j, Y') }}</td>
                        <td class="actions">
                            <a href="{{ route('announcements.show', $announcement) }}" class="btn btn-secondary btn-sm">View</a>
                            <a href="{{ route('announcements.edit', $announcement) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form action="{{ route('announcements.destroy', $announcement) }}" method="POST" onsubmit="return confirm('Delete this announcement?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>

<div class="pagination">{{ $announcements->links() }}</div>
@endsection

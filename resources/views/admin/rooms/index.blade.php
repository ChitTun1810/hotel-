@extends('adminlte::page')

@section('title', 'Manage Rooms')

@section('content_header')
    <h1><i class="fas fa-door-open mr-2" style="color:#c9a84c"></i> Rooms Management</h1>
@stop

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
    </div>
@endif

<div class="card card-dark card-outline">
    <div class="card-header">
        <h3 class="card-title">All Rooms ({{ $rooms->total() }})</h3>
        <div class="card-tools">
            <a href="{{ route('admin.rooms.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus mr-1"></i> Add Room
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Price/Night</th>
                    <th>Capacity</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($rooms as $room)
                <tr>
                    <td>{{ $room->id }}</td>
                    <td><strong>{{ $room->name }}</strong></td>
                    <td><span class="badge badge-info">{{ ucfirst($room->type) }}</span></td>
                    <td>${{ number_format($room->price_per_night, 2) }}</td>
                    <td><i class="fas fa-users text-muted mr-1"></i>{{ $room->capacity }}</td>
                    <td>
                        @if($room->is_available)
                            <span class="badge badge-success">Available</span>
                        @else
                            <span class="badge badge-secondary">Unavailable</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.rooms.edit', $room) }}" class="btn btn-xs btn-warning mr-1">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form method="POST" action="{{ route('admin.rooms.destroy', $room) }}" style="display:inline"
                              onsubmit="return confirm('Delete this room?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-xs btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No rooms found. <a href="{{ route('admin.rooms.create') }}">Add one</a>.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($rooms->hasPages())
    <div class="card-footer">
        {{ $rooms->links() }}
    </div>
    @endif
</div>
@stop

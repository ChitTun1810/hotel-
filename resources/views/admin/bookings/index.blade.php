@extends('adminlte::page')

@section('title', 'Bookings')

@section('content_header')
    <h1><i class="fas fa-calendar-alt mr-2" style="color:#c9a84c"></i> Bookings Management</h1>
@stop

@section('content')

@if(session('success'))
    <div class="alert alert-success alert-dismissible">
        <button type="button" class="close" data-dismiss="alert">&times;</button>
        <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
    </div>
@endif

{{-- Filter --}}
<div class="card card-dark card-outline">
    <div class="card-header">
        <h3 class="card-title">Filter Bookings</h3>
    </div>
    <div class="card-body py-2">
        <form method="GET" class="form-inline">
            <label class="mr-2">Status:</label>
            <select name="status" class="form-control form-control-sm mr-2" onchange="this.form.submit()">
                <option value="">All</option>
                @foreach(['pending','confirmed','cancelled'] as $s)
                    <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            @if(request('status'))
                <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-outline-secondary">Clear</a>
            @endif
        </form>
    </div>
</div>

<div class="card card-dark card-outline">
    <div class="card-header">
        <h3 class="card-title">All Bookings ({{ $bookings->total() }})</h3>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Guest</th>
                    <th>Room</th>
                    <th>Check-In</th>
                    <th>Check-Out</th>
                    <th>Nights</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                <tr>
                    <td>{{ $booking->id }}</td>
                    <td>
                        <strong>{{ $booking->user->name }}</strong><br>
                        <small class="text-muted">{{ $booking->user->email }}</small>
                    </td>
                    <td>{{ $booking->room->name }}</td>
                    <td>{{ $booking->check_in->format('M d, Y') }}</td>
                    <td>{{ $booking->check_out->format('M d, Y') }}</td>
                    <td>{{ $booking->nights }}</td>
                    <td><strong>${{ number_format($booking->total_price, 2) }}</strong></td>
                    <td>
                        <span class="badge badge-{{ $booking->status_badge }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                    </td>
                    <td>
                        <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" style="display:inline">
                            @csrf @method('PATCH')
                            <select name="status" class="form-control form-control-sm d-inline-block" style="width:auto"
                                    onchange="this.form.submit()">
                                @foreach(['pending','confirmed','cancelled'] as $s)
                                    <option value="{{ $s }}" {{ $booking->status == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                @endforeach
                            </select>
                        </form>
                        <form method="POST" action="{{ route('admin.bookings.destroy', $booking) }}" style="display:inline"
                              onsubmit="return confirm('Delete this booking?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-danger ml-1"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="9" class="text-center text-muted py-4">No bookings found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($bookings->hasPages())
    <div class="card-footer">
        {{ $bookings->appends(request()->query())->links() }}
    </div>
    @endif
</div>
@stop

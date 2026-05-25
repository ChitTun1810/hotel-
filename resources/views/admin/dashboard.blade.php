@extends('adminlte::page')

@section('title', 'Hotel Dashboard')

@section('content_header')
    <h1><i class="fas fa-tachometer-alt mr-2" style="color:#c9a84c"></i> Dashboard</h1>
@stop

@section('content')
<div class="row">
    {{-- Stats Cards --}}
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-gradient-dark" style="border-left:4px solid #c9a84c">
            <div class="inner">
                <h3>{{ $stats['total_rooms'] }}</h3>
                <p>Total Rooms</p>
            </div>
            <div class="icon"><i class="fas fa-door-open"></i></div>
            <a href="{{ route('admin.rooms.index') }}" class="small-box-footer">Manage Rooms <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $stats['available_rooms'] }}</h3>
                <p>Available Rooms</p>
            </div>
            <div class="icon"><i class="fas fa-check-circle"></i></div>
            <a href="{{ route('admin.rooms.index') }}" class="small-box-footer">View Rooms <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $stats['total_bookings'] }}</h3>
                <p>Total Bookings</p>
            </div>
            <div class="icon"><i class="fas fa-calendar-check"></i></div>
            <a href="{{ route('admin.bookings.index') }}" class="small-box-footer">View Bookings <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-md-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>${{ number_format($stats['total_revenue'], 0) }}</h3>
                <p>Total Revenue</p>
            </div>
            <div class="icon"><i class="fas fa-dollar-sign"></i></div>
            <a href="{{ route('admin.bookings.index') }}" class="small-box-footer">View Details <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="row">
    {{-- Booking Status Cards --}}
    <div class="col-md-4">
        <div class="info-box">
            <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-clock"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Pending Bookings</span>
                <span class="info-box-number">{{ $stats['pending'] }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box">
            <span class="info-box-icon bg-success elevation-1"><i class="fas fa-check"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Confirmed Bookings</span>
                <span class="info-box-number">{{ $stats['confirmed'] }}</span>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="info-box">
            <span class="info-box-icon bg-danger elevation-1"><i class="fas fa-times"></i></span>
            <div class="info-box-content">
                <span class="info-box-text">Cancelled Bookings</span>
                <span class="info-box-number">{{ $stats['cancelled'] }}</span>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card card-dark card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-list mr-1"></i> Recent Bookings</h3>
                <div class="card-tools">
                    <a href="{{ route('admin.bookings.index') }}" class="btn btn-sm btn-primary">View All</a>
                </div>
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
                         </tr>
                     </thead>
                     <tbody>
                         @forelse($recentBookings as $booking)
                         <tr>
                             <td>{{ $booking->id }}</td>
                             <td>{{ $booking->user->name }}</td>
                             <td>{{ $booking->room->name }}</td>
                             <td>{{ $booking->check_in->format('M d, Y') }}</td>
                             <td>{{ $booking->check_out->format('M d, Y') }}</td>
                             <td>{{ $booking->nights }}</td>
                             <td>${{ number_format($booking->total_price, 2) }}</td>
                             <td>
                                 <span class="badge badge-{{ $booking->status_badge }}">
                                     {{ ucfirst($booking->status) }}
                                 </span>
                             </td>
                         </tr>
                         @empty
                         <tr><td colspan="8" class="text-center text-muted py-4">No bookings yet.</td></tr>
                         @endforelse
                     </tbody>
                 </table>
            </div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    .small-box { border-radius: 6px; }
</style>
@stop

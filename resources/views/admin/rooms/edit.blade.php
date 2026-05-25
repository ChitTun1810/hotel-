@extends('adminlte::page')

@section('title', 'Edit Room')

@section('content_header')
    <h1><i class="fas fa-edit mr-2" style="color:#c9a84c"></i> Edit Room</h1>
@stop

@section('content')
<div class="row justify-content-center">
<div class="col-md-8">
<div class="card card-dark card-outline">
    <div class="card-header">
        <h3 class="card-title">Edit: {{ $room->name }}</h3>
        <div class="card-tools">
            <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> Back
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.rooms.update', $room) }}">
            @csrf @method('PUT')

            <div class="form-group">
                <label>Room Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $room->name) }}" required>
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Room Type <span class="text-danger">*</span></label>
                        <select name="type" class="form-control @error('type') is-invalid @enderror" required>
                            @foreach(['single','double','suite','deluxe'] as $type)
                                <option value="{{ $type }}" {{ old('type', $room->type) == $type ? 'selected' : '' }}>{{ ucfirst($type) }}</option>
                            @endforeach
                        </select>
                        @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Capacity (guests)</label>
                        <input type="number" name="capacity" class="form-control"
                               value="{{ old('capacity', $room->capacity) }}" min="1" max="20" required>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Price Per Night ($)</label>
                <div class="input-group">
                    <div class="input-group-prepend"><span class="input-group-text">$</span></div>
                    <input type="number" name="price_per_night" step="0.01" min="0"
                           class="form-control" value="{{ old('price_per_night', $room->price_per_night) }}" required>
                </div>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description', $room->description) }}</textarea>
            </div>

            <div class="form-group">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input" id="is_available" name="is_available" value="1"
                           {{ old('is_available', $room->is_available) ? 'checked' : '' }}>
                    <label class="form-check-label" for="is_available">Room is Available</label>
                </div>
            </div>

            <div class="text-right">
                <a href="{{ route('admin.rooms.index') }}" class="btn btn-secondary mr-2">Cancel</a>
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save mr-1"></i> Update Room
                </button>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@stop

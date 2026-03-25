@extends('companyAdmin.layouts.master')

@section('main-content')
<div class="container">
    <h1>Edit Water Tank</h1>

    <form method="POST" action="{{ route('company-water_tank.update') }}">
        @csrf

        <div class="form-group">
            <label>Capacity Liters</label>
            <input type="number" name="capacity_liters" class="form-control" value="{{ $tank->capacity_liters }}" required>
        </div>

        <div class="form-group">
            <label>Current Liters</label>
            <input type="number" name="current_liters" class="form-control" value="{{ $tank->current_liters }}" required>
        </div>

        <button type="submit" class="btn btn-success mt-2">Update Tank</button>
        <a href="{{ route('company-water_tank.index') }}" class="btn btn-secondary mt-2">Back</a>
    </form>
</div>
@endsection

@extends('companyAdmin.layouts.master')

@section('main-content')
<div class="container-fluid py-4">

    <div class="card shadow-sm border-0">
        <div class="card-body">

            {{-- Header --}}
            <div class="row mb-4">
                <div class="col">
                    <h3 class="fw-bold mb-1">Refill Log Details</h3>
                    <p class="text-muted mb-0">Detailed information about this refill</p>
                </div>
            </div>

            {{-- Details Table --}}
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <tbody>
                        <tr>
                            <th>ID</th>
                            <td>{{ $refillLog->id }}</td>
                        </tr>
                        <tr>
                            <th>Water Tank ID</th>
                            <td>{{ $refillLog->water_tank_id }}</td>
                        </tr>
                        <tr>
                            <th>Refilled To (Liters)</th>
                            <td>{{ number_format($refillLog->refilled_to_liters) }} L</td>
                        </tr>
                        <tr>
                            <th>Created At</th>
                            <td>{{ $refillLog->created_at->format('d-m-Y H:i') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            {{-- Back Button --}}
            <a href="{{ route('refill-logs.index') }}" class="btn btn-secondary mt-3">
                <i class="bi bi-arrow-left"></i> Back to Logs
            </a>

        </div>
    </div>

</div>
@endsection

@section('styles')
<style>
.table th {
    width: 200px;
    text-align: left;
}
.table td {
    text-align: left;
}
</style>
@endsection

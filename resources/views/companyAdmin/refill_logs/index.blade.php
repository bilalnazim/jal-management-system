@extends('companyAdmin.layouts.master')

@section('main-content')
<div class="container-fluid py-4">

    <div class="card shadow-sm border-0">
        <div class="card-body">

            {{-- Header --}}
            <div class="row mb-4">
                <div class="col">
                    <h3 class="fw-bold mb-1">Refill Logs</h3>
                    <p class="text-muted mb-0">Track all water tank refills with timestamps</p>
                </div>
            </div>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Logs Table --}}
          <div class="table-responsive">
    <table id="logsTable" class="table table-striped table-hover align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>Refilled To (Liters)</th>
                <th>Refilled At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
            <tr>
                <td>{{ $log->id }}</td>
                <td>{{ number_format($log->refilled_to_liters) }} L</td>
                <td>{{ $log->created_at->format('d-m-Y H:i') }}</td>
                <td>
                    <a href="{{ route('refill-logs.show', $log->id) }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-eye"></i> View
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>


            {{-- Back Button --}}
            <a href="{{ route('company-water_tank.index') }}" class="btn btn-secondary mt-3">
                <i class="bi bi-arrow-left"></i> Back to Dashboard
            </a>

        </div>
    </div>

</div>



<script>
$(document).ready(function () {
    $('#logsTable').DataTable({
        paging: true,
        pageLength: 10,
        lengthChange: false,
        ordering: true,
        searching: true,
        info: true
    });
});
</script>


@endsection

@section('styles')
<style>
.table thead th {
    vertical-align: middle;
    text-align: center;
}
.table tbody td {
    vertical-align: middle;
    text-align: center;
}
</style>
@endsection

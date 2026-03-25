@extends('companyAdmin.layouts.master')

@section('main-content')
<div class="container-fluid py-4">

    <div class="card shadow border-0">
        <div class="card-body">

            {{-- Header --}}
            <div class="row mb-4">
                <div class="col">
                    <h3 class="fw-bold mb-1">Water Tank Dashboard</h3>
                    <p class="text-muted mb-0">Live virtual tank status & refill control</p>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row">
                {{-- Tank Visual --}}
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card border-0 bg-light text-center h-100">
                        <div class="card-body">

                            <h5 class="fw-semibold mb-3">Tank Level</h5>

                            <div class="tank-wrapper mx-auto">
                                <div class="tank">
                                    <div class="water" style="height: {{ $percentage }}%;">
                                        <span>{{ number_format($tank->current_liters) }} L</span>
                                    </div>
                                </div>
                            </div>

                            <p class="mt-3 mb-1 fw-semibold">
                                {{ number_format($tank->current_liters) }}
                                /
                                {{ number_format($tank->capacity_liters) }} Liters
                            </p>

                            <small class="text-muted">
                                {{ $percentage }}% remaining
                            </small>

                        </div>
                    </div>
                </div>

                {{-- Actions --}}
                <div class="col-lg-8 col-md-6 mb-4">
                    <div class="card border-0 bg-light h-100">
                        <div class="card-body">

                            <h5 class="fw-semibold mb-3">Tank Actions</h5>

                            <form method="POST" action="{{ route('company-water_tank.refill') }}">
                                @csrf
                                <button class="btn btn-primary btn-lg w-100 mb-3">
                                    <i class="bi bi-arrow-repeat me-1"></i>
                                    Refill Tank (Full)
                                </button>
                            </form>
<a href="{{ route('company-water_tank.edit') }}"
                               class="btn btn-outline-info w-100">
                                <i class="bi bi-clock-history me-1"></i>
                                Edit Tank
                            </a>

                          
                            <a href="{{ route('refill-logs.index') }}"
                               class="btn btn-outline-info w-100">
                                <i class="bi bi-clock-history me-1"></i>
                                View Refill Logs
                            </a>

                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection

@section('styles')
<style>
/* Tank Visual */
.tank-wrapper {
    display: flex;
    justify-content: center;
}

.tank {
    width: 180px;
    height: 360px;
    border: 4px solid #2f2f2f;
    border-radius: 14px;
    position: relative;
    overflow: hidden;
    background: #f8f9fa;
}

.water {
    position: absolute;
    bottom: 0;
    width: 100%;
    background: linear-gradient(180deg, #4facfe, #00f2fe);
    transition: height 1s ease-in-out;
    display: flex;
    justify-content: center;
    align-items: flex-end;
    color: #ffffff;
    font-weight: 600;
    padding-bottom: 8px;
    box-shadow: inset 0 10px 15px rgba(255,255,255,0.2);
}

/* Responsive */
@media (max-width: 768px) {
    .tank {
        width: 150px;
        height: 300px;
    }
}
</style>
@endsection

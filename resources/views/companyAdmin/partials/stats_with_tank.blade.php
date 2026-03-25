@php
    $statsKeys = ['sales','receive','due','expense','purchase','profit'];
@endphp

<!-- LEFT : STATS -->
<div class="col-lg-10 p-3">
    <div class="row row-cols-lg-6 row-cols-md-3 row-cols-sm-2 g-3">

        @foreach ($statsKeys as $key)
            <div class="col">
                <div class="card h-100 border border-success shadow-sm">
                    <div class="card-body text-center d-flex flex-column justify-content-center">
                        <h6 class="text-primary mb-2" style="font-size:25px;">
                            {{ ucfirst($key) }}
                        </h6>
                        <h5 class="counter text-primary mb-0">
                            {{ $data[$period][$key] ?? 0 }}
                        </h5>
                    </div>
                </div>
            </div>
        @endforeach

    </div>
</div>

<!-- RIGHT : WATER TANK -->
<div class="col-lg-2 p-3 border-start">
    <div class="card h-100 shadow-sm">
        <div class="card-header text-center bg-primary text-white py-1">
            Water Tank
        </div>

        <div class="card-body text-center p-2 d-flex flex-column justify-content-center">
            @php
                $current  = $tank->current_liters ?? 0;
                $capacity = $tank->capacity_liters ?? 1;

                $percentage = round(($current / $capacity) * 100);
                $percentage = max(0, min(100, $percentage));

                $gifIndex = $percentage > 0
                    ? min(10, ceil($percentage / 10))
                    : 1;
            @endphp

            <img src="{{ asset('images/water_tank/gif' . $gifIndex . '.gif') }}"
                 class="img-fluid mx-auto mb-1"
                 style="max-height:90px;"
                 alt="Water Tank">

            <small class="fw-bold">{{ $percentage }}%</small>
            <small class="text-muted">
                {{ number_format($current) }} /
                {{ number_format($capacity) }} L
            </small>
        </div>
    </div>
</div>

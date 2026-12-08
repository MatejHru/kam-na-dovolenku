@extends('layouts.app')

@section('title', $destination->name . ' — Detail destinácie')

@section('content')
<div class="mb-4">
    <a href="javascript:history.back()" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Späť na výsledky
    </a>
</div>

<div class="row g-4">
    {{-- Hlavička --}}
    <div class="col-12">
        <div class="card p-4">
            <div class="d-flex align-items-center gap-3 flex-wrap">
                <img src="https://www.geonames.org/flags/x/{{ strtolower($destination->country_code) }}.gif"
                     alt="{{ $destination->country }}" style="height:40px;">
                <div>
                    <h1 class="h2 mb-0 fw-bold">{{ $destination->name }}</h1>
                    <p class="text-muted mb-0">{{ $destination->country }} &middot; Hlavné mesto: {{ $destination->capital }}</p>
                </div>
                <div class="ms-auto">
                    @foreach($destination->types as $type)
                        <span class="badge bg-primary me-1">{{ $type->name }}</span>
                    @endforeach
                </div>
            </div>
            <p class="mt-3 mb-0">{{ $destination->description }}</p>
        </div>
    </div>

    {{-- Počasie v zvolenom mesiaci --}}
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="bi bi-calendar3 text-primary me-2"></i>
                Počasie v mesiaci
                {{ ['','Január','Február','Marec','Apríl','Máj','Jún','Júl','August','September','Október','November','December'][$month] }}
            </h5>
            @if($tempData)
                <div class="row text-center g-3">
                    <div class="col-4">
                        <div class="bg-light rounded p-3">
                            <div class="text-muted small">Priemer</div>
                            <div class="fs-3 fw-bold text-danger">{{ $tempData->avg_temp }}°C</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="bg-light rounded p-3">
                            <div class="text-muted small">Minimum</div>
                            <div class="fs-3 fw-bold text-info">{{ $tempData->min_temp }}°C</div>
                        </div>
                    </div>
                    <div class="col-4">
                        <div class="bg-light rounded p-3">
                            <div class="text-muted small">Maximum</div>
                            <div class="fs-3 fw-bold text-warning">{{ $tempData->max_temp }}°C</div>
                        </div>
                    </div>
                </div>
            @else
                <p class="text-muted">Historické dáta pre tento mesiac nie sú k dispozícii.</p>
            @endif

            {{-- Aktuálna predpoveď --}}
            <hr>
            <h6 class="fw-semibold">Aktuálna predpoveď počasia</h6>
            @if($weather)
            <div class="d-flex align-items-center gap-3">
                <img src="https://openweathermap.org/img/wn/{{ $weather['icon'] }}@2x.png"
                     alt="{{ $weather['description'] }}" style="width:60px;">
                <div>
                    <div class="fs-4 fw-bold">{{ $weather['temp'] }}°C</div>
                    <div class="text-muted text-capitalize">{{ $weather['description'] }}</div>
                    <div class="small text-muted">Pocitová: {{ $weather['feels_like'] }}°C</div>
                    @if($weather['city'] !== $destination->name)
                        <div class="small text-muted">Zdroj: {{ $weather['city'] }}</div>
                    @endif
                </div>
            </div>
            @else
            <div class="alert alert-warning py-2 mb-0">
                <i class="bi bi-cloud-slash me-1"></i>
                Aktuálna predpoveď momentálne nie je dostupná.
                @if(!config('services.openweathermap.key'))
                    <span class="small d-block mt-1">Nastav <code>OPENWEATHERMAP_API_KEY</code> v <code>.env</code>.</span>
                @endif
            </div>
            @endif
        </div>
    </div>

    {{-- Mena a kurz --}}
    <div class="col-md-6">
        <div class="card p-4 h-100">
            <h5 class="fw-bold mb-3"><i class="bi bi-currency-exchange text-success me-2"></i>Mena a kurz</h5>
            <div class="mb-3">
                <span class="badge bg-success fs-6">{{ $destination->currency_code }}</span>
            </div>
            @if($destination->currency_code === 'EUR')
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-1"></i>
                    Táto krajina používa euro — žiadna konverzia nie je potrebná.
                </div>
            @elseif($exchangeRate)
                <div class="alert alert-light border">
                    <strong>1 EUR</strong> = <strong>{{ number_format($exchangeRate, 4) }} {{ $destination->currency_code }}</strong>
                    <div class="small text-muted mt-1">Aktuálny kurz z externého API</div>
                </div>
            @else
                <div class="alert alert-warning">
                    <i class="bi bi-exclamation-triangle me-1"></i>
                    Kurz pre {{ $destination->currency_code }} momentálne nie je dostupný.
                </div>
            @endif
        </div>
    </div>

    {{-- Prečo práve teraz --}}
    <div class="col-12">
        <div class="card p-4">
            <h5 class="fw-bold mb-3"><i class="bi bi-lightbulb-fill text-warning me-2"></i>Prečo práve teraz?</h5>
            <p class="mb-0 lead">{{ $whyNow }}</p>
        </div>
    </div>
</div>
@endsection

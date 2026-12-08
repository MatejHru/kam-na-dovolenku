@extends('layouts.app')

@section('title', 'Všetky destinácie')

@section('hero')
<div class="hero text-center">
    <div class="container">
        <h1 class="display-5 fw-bold mb-2"><i class="bi bi-geo-alt-fill me-2"></i>Všetky destinácie</h1>
        <p class="lead mb-0">Prehľad všetkých miest v databáze.</p>
    </div>
</div>
@endsection

@section('content')
<div class="row g-4">
    @foreach($destinations as $dest)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 p-3">
            <div class="d-flex align-items-center mb-2">
                <img src="https://www.geonames.org/flags/x/{{ strtolower($dest->country_code) }}.gif"
                     alt="{{ $dest->country }}" class="me-2" style="height:22px;">
                <div>
                    <h5 class="mb-0 fw-bold">{{ $dest->name }}</h5>
                    <small class="text-muted">{{ $dest->country }}</small>
                </div>
            </div>

            <div class="mb-2">
                @foreach($dest->types as $type)
                    <span class="badge bg-primary me-1 mb-1">{{ $type->name }}</span>
                @endforeach
            </div>

            <p class="text-muted small mb-3">{{ \Illuminate\Support\Str::limit($dest->description, 110) }}</p>

            <div class="small text-muted mb-3">
                <i class="bi bi-airplane me-1"></i>{{ $dest->flight_hours }}h letu z Viedne
            </div>

            <a href="{{ route('destination.show', $dest->id) }}?month={{ date('n') }}" class="btn btn-primary mt-auto">
                <i class="bi bi-info-circle me-1"></i>Otvoriť detail
            </a>
        </div>
    </div>
    @endforeach
</div>
@endsection

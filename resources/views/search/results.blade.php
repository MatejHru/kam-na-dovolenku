@extends('layouts.app')

@section('title', 'Výsledky vyhľadávania')

@section('hero')
<div class="hero text-center">
    <div class="container">
        <h1 class="display-5 fw-bold mb-2"><i class="bi bi-map-fill me-2"></i>Odporúčané destinácie</h1>
        <p class="lead mb-0">Našli sme {{ $results->count() }} destinácií. Počet dní cesty: {{ $days }}.</p>
    </div>
</div>
@endsection

@push('styles')
<style>
    .destination-card { transition: transform .2s, box-shadow .2s; cursor: pointer; }
    .destination-card:hover { transform: translateY(-4px); box-shadow: 0 8px 30px rgba(0,0,0,.15) !important; }
    .badge-type { font-size: .75rem; }
    .score-badge { position: absolute; top: 16px; right: 16px; }
    .compare-check { position: absolute; top: 16px; left: 16px; }
</style>
@endpush

@section('content')

{{-- Porovnanie --}}
<form id="compareForm" action="{{ route('destination.compare') }}" method="GET">
    <input type="hidden" name="month" value="{{ $month }}">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i>Nové vyhľadávanie
        </a>
        <button type="submit" class="btn btn-outline-primary btn-sm" id="compareBtn" disabled>
            <i class="bi bi-columns-gap me-1"></i>Porovnať vybrané (0/2)
        </button>
    </div>

    @if($results->isEmpty())
        <div class="text-center py-5">
            <i class="bi bi-emoji-frown display-1 text-muted"></i>
            <h3 class="mt-3 text-muted">Nenašli sa žiadne destinácie</h3>
            <p class="text-muted">Skús zmeniť preferencie a vyhľadaj znova.</p>
            <a href="{{ route('home') }}" class="btn btn-primary">Skúsiť znova</a>
        </div>
    @else
    <div class="row g-4">
        @foreach($results as $item)
        @php $dest = $item['destination']; @endphp
        <div class="col-md-6 col-lg-4">
            <div class="card destination-card h-100 position-relative">
                {{-- Checkbox na porovnanie --}}
                <div class="compare-check">
                    <input class="form-check-input compare-checkbox" type="checkbox"
                           name="ids[]" value="{{ $dest->id }}"
                           style="width:1.3em;height:1.3em;">
                </div>

                {{-- Skóre zhody --}}
                <span class="badge bg-primary score-badge rounded-pill">
                    <i class="bi bi-star-fill me-1"></i>{{ $item['score'] }} b.
                </span>

                <div class="card-body p-4">
                    {{-- Vlajka + názov --}}
                    <div class="d-flex align-items-center mb-3">
                        <img src="https://www.geonames.org/flags/x/{{ strtolower($dest->country_code) }}.gif"
                             alt="{{ $dest->country }}" class="me-2" style="height:24px;">
                        <div>
                            <h5 class="mb-0 fw-bold">{{ $dest->name }}</h5>
                            <small class="text-muted">{{ $dest->country }}</small>
                        </div>
                    </div>

                    {{-- Typy --}}
                    <div class="mb-3">
                        @foreach($dest->types as $type)
                            <span class="badge bg-light text-dark border badge-type me-1 mb-1">
                                @switch($type->slug)
                                    @case('beach') 🏖️ @break
                                    @case('mountains') 🏔️ @break
                                    @case('historical') 🏛️ @break
                                    @case('city') 🌆 @break
                                    @case('adventure') ⚡ @break
                                @endswitch
                                {{ $type->name }}
                            </span>
                        @endforeach
                    </div>

                    {{-- Teplota --}}
                    @if($item['tempData'])
                    <div class="mb-3 p-2 bg-light rounded">
                        <small class="text-muted d-block mb-1">
                            Priemer v mesiaci {{ $month }}
                        </small>
                        <span class="fw-bold text-danger fs-5">{{ $item['tempData']->avg_temp }}°C</span>
                        <small class="text-muted">
                            ({{ $item['tempData']->min_temp }}° / {{ $item['tempData']->max_temp }}°)
                        </small>
                    </div>
                    @endif

                    {{-- Dôvody odporúčania --}}
                    @if(!empty($item['reasons']))
                    <div class="mb-3">
                        <small class="text-muted fw-semibold">Prečo odporúčame:</small>
                        <ul class="list-unstyled mt-1 mb-0">
                            @foreach($item['reasons'] as $reason)
                                <li class="small"><i class="bi bi-check-circle-fill text-success me-1"></i>{{ $reason }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="d-flex align-items-center text-muted small">
                        <i class="bi bi-airplane me-1"></i>
                        {{ $dest->flight_hours }}h letu z Viedne
                    </div>
                </div>

                <div class="card-footer bg-transparent border-0 p-4 pt-0">
                    <a href="{{ route('destination.show', $dest->id) }}?month={{ $month }}&search_id={{ $search->id }}"
                       class="btn btn-primary w-100">
                        <i class="bi bi-info-circle me-1"></i>Detail destinácie
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</form>
@endsection

@push('scripts')
<script>
const checkboxes = document.querySelectorAll('.compare-checkbox');
const compareBtn = document.getElementById('compareBtn');

checkboxes.forEach(cb => {
    cb.addEventListener('change', () => {
        const checked = document.querySelectorAll('.compare-checkbox:checked');
        const count = checked.length;
        compareBtn.disabled = count !== 2;
        compareBtn.innerHTML = `<i class="bi bi-columns-gap me-1"></i>Porovnať vybrané (${count}/2)`;

        if (count > 2) {
            cb.checked = false;
        }
    });
});
</script>
@endpush

@extends('layouts.app')

@section('title', 'Kam na dovolenku? — Vyhľadávanie')

@section('hero')
<div class="hero text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3"><i class="bi bi-globe2 me-2"></i>Kam na dovolenku?</h1>
        <p class="lead mb-0">Povedz nám, čo od dovolenky chceš — a my nájdeme to pravé miesto pre teba.</p>
    </div>
</div>
@endsection

@push('styles')
<style>
    .choice-card {
        cursor: pointer;
        transition: all .15s ease;
        border: 1px solid #dee2e6;
    }
    .choice-card:hover {
        border-color: #1a73e8;
        box-shadow: 0 0 0 2px rgba(26,115,232,.1);
    }
    .choice-card.selected {
        border-color: #1a73e8;
        background: rgba(26,115,232,.08);
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card p-4 p-md-5">
            <h2 class="h4 mb-4 text-primary"><i class="bi bi-sliders me-2"></i>Čo od dovolenky chcem?</h2>

            <form action="{{ route('search.results') }}" method="POST">
                @csrf

                {{-- Kedy --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold" for="travel-month">Kedy chceš cestovať?</label>
                    <select name="month" id="travel-month" class="form-select @error('month') is-invalid @enderror">
                        <option value="">— Vyber mesiac —</option>
                        @foreach(['Január','Február','Marec','Apríl','Máj','Jún','Júl','August','September','Október','November','December'] as $i => $m)
                            <option value="{{ $i+1 }}" {{ old('month') == $i+1 ? 'selected' : '' }}>{{ $m }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted">Vyber mesiac alebo zadaj dátumový rozsah nižšie.</small>
                    @error('month')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Alebo konkrétny dátumový rozsah</label>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label for="travel-start" class="form-label">Prvý deň</label>
                            <input type="date" name="start_date" id="travel-start"
                                   class="form-control @error('start_date') is-invalid @enderror"
                                   value="{{ old('start_date') }}">
                            @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label for="travel-end" class="form-label">Posledný deň</label>
                            <input type="date" name="end_date" id="travel-end"
                                   class="form-control @error('end_date') is-invalid @enderror"
                                   value="{{ old('end_date') }}">
                            @error('end_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>

                {{-- Počet dní --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold" for="travel-days">Ako dlho? (počet dní pri výbere mesiaca)</label>
                    <input type="number" name="days" id="travel-days" min="1" max="365"
                           class="form-control @error('days') is-invalid @enderror"
                           value="{{ old('days', 7) }}" placeholder="napr. 7">
                    @error('days')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                {{-- Typ dovolenky --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Čo hľadáš? <small class="text-muted">(môžeš vybrať viac)</small></label>
                    @error('types')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                    <div class="row g-2">
                        @foreach($types as $type)
                        <div class="col-md-6">
                            <div class="form-check rounded p-3 choice-card @if(is_array(old('types')) && in_array($type->slug, old('types'))) selected @endif" data-target="type_{{ $type->slug }}">
                                <input class="form-check-input" type="checkbox" name="types[]"
                                       value="{{ $type->slug }}" id="type_{{ $type->slug }}"
                                       {{ is_array(old('types')) && in_array($type->slug, old('types')) ? 'checked' : '' }}>
                                <label class="form-check-label fw-medium" for="type_{{ $type->slug }}">
                                    @switch($type->slug)
                                        @case('beach') <i class="bi bi-umbrella-fill text-warning me-1"></i> @break
                                        @case('mountains') <i class="bi bi-triangle-fill text-success me-1"></i> @break
                                        @case('historical') <i class="bi bi-building-fill text-secondary me-1"></i> @break
                                        @case('city') <i class="bi bi-buildings-fill text-info me-1"></i> @break
                                        @case('adventure') <i class="bi bi-lightning-fill text-danger me-1"></i> @break
                                    @endswitch
                                    {{ $type->name }}
                                </label>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Teplota --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Preferovaná teplota</label>
                    @error('temperature_pref')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                    <div class="row g-2">
                        @foreach([
                            ['hot','Horúco (30°C+)','bi-thermometer-high text-danger'],
                            ['warm','Teplo (20–29°C)','bi-thermometer-half text-warning'],
                            ['pleasant','Príjemne (10–19°C)','bi-thermometer-low text-info'],
                            ['any','Jedno mi to','bi-dash-circle text-secondary'],
                        ] as [$val,$label,$icon])
                        <div class="col-md-6">
                            <div class="form-check rounded p-3 choice-card @if(old('temperature_pref', 'any') === $val) selected @endif" data-target="temp_{{ $val }}">
                                <input class="form-check-input" type="radio" name="temperature_pref"
                                       value="{{ $val }}" id="temp_{{ $val }}"
                                       {{ old('temperature_pref', 'any') === $val ? 'checked' : '' }}>
                                <label class="form-check-label" for="temp_{{ $val }}">
                                    <i class="bi {{ $icon }} me-1"></i>{{ $label }}
                                </label>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                {{-- Vzdialenosť --}}
                <div class="mb-4">
                    <label class="form-label fw-semibold">Ako ďaleko si ochotný letieť z Viedne?</label>
                    @error('distance_pref')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                    <div class="row g-2">
                        @foreach([
                            ['short','Do 3 hodín letu','bi-airplane text-success'],
                            ['medium','Do 5 hodín letu','bi-airplane-engines text-primary'],
                            ['any','Kdekoľvek','bi-globe2 text-secondary'],
                        ] as [$val,$label,$icon])
                        <div class="col-md-4">
                            <div class="form-check rounded p-3 choice-card @if(old('distance_pref', 'any') === $val) selected @endif" data-target="dist_{{ $val }}">
                                <input class="form-check-input" type="radio" name="distance_pref"
                                       value="{{ $val }}" id="dist_{{ $val }}"
                                       {{ old('distance_pref', 'any') === $val ? 'checked' : '' }}>
                                <label class="form-check-label" for="dist_{{ $val }}">
                                    <i class="bi {{ $icon }} me-1"></i>{{ $label }}
                                </label>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100 mt-2">
                    <i class="bi bi-search me-2"></i>Nájdi mi dovolenku!
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const cards = document.querySelectorAll('.choice-card');
    const month = document.getElementById('travel-month');
    const start = document.getElementById('travel-start');
    const end = document.getElementById('travel-end');
    const days = document.getElementById('travel-days');

    function updateDateFields() {
        days.disabled = Boolean(start.value || end.value);
        end.min = start.value;
    }

    month.addEventListener('change', () => {
        if (month.value) {
            start.value = '';
            end.value = '';
        }
        updateDateFields();
    });
    for (const date of [start, end]) {
        date.addEventListener('change', () => {
            if (start.value || end.value) month.value = '';
            updateDateFields();
        });
    }

    function refreshSelection() {
        cards.forEach((card) => {
            const input = document.getElementById(card.dataset.target);
            if (input) card.classList.toggle('selected', input.checked);
        });
    }

    cards.forEach((card) => {
        const input = document.getElementById(card.dataset.target);
        if (!input) return;
        input.addEventListener('change', refreshSelection);
        card.addEventListener('click', (e) => {
            if (!e.target.closest('input, label')) input.click();
        });
    });

    updateDateFields();
    refreshSelection();
})();
</script>
@endpush

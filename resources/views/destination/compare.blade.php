@extends('layouts.app')

@section('title', 'Porovnanie destinácií')

@section('content')
<div class="mb-4">
    <a href="javascript:history.back()" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Späť na výsledky
    </a>
</div>

<h2 class="fw-bold mb-4"><i class="bi bi-columns-gap text-primary me-2"></i>Porovnanie destinácií</h2>

@php
$monthNames = ['','Január','Február','Marec','Apríl','Máj','Jún','Júl','August','September','Október','November','December'];
@endphp

<div class="card p-0 overflow-hidden">
    <table class="table table-bordered mb-0 align-middle">
        <thead class="table-primary">
            <tr>
                <th style="width:220px">Vlastnosť</th>
                @foreach($data as $item)
                    <th class="text-center">
                        <img src="https://www.geonames.org/flags/x/{{ strtolower($item['destination']->country_code) }}.gif"
                             alt="" class="me-1" style="height:20px;">
                        {{ $item['destination']->name }}
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="fw-semibold">Krajina</td>
                @foreach($data as $item)
                    <td class="text-center">{{ $item['destination']->country }}</td>
                @endforeach
            </tr>
            <tr>
                <td class="fw-semibold">Hlavné mesto</td>
                @foreach($data as $item)
                    <td class="text-center">{{ $item['destination']->capital }}</td>
                @endforeach
            </tr>
            <tr>
                <td class="fw-semibold">Typ destinácie</td>
                @foreach($data as $item)
                    <td class="text-center">
                        @foreach($item['destination']->types as $type)
                            <span class="badge bg-primary me-1">{{ $type->name }}</span>
                        @endforeach
                    </td>
                @endforeach
            </tr>
            <tr>
                <td class="fw-semibold">Počasie v {{ $monthNames[$month] }}</td>
                @foreach($data as $item)
                    <td class="text-center">
                        @if($item['tempData'])
                            <span class="text-danger fw-bold">{{ $item['tempData']->avg_temp }}°C</span>
                            <small class="text-muted d-block">
                                min {{ $item['tempData']->min_temp }}° / max {{ $item['tempData']->max_temp }}°
                            </small>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                @endforeach
            </tr>
            <tr>
                <td class="fw-semibold">Mena</td>
                @foreach($data as $item)
                    <td class="text-center">
                        <span class="badge bg-success">{{ $item['destination']->currency_code }}</span>
                        @if($item['destination']->currency_code === 'EUR')
                            <div class="small text-muted mt-1">Eurová zóna</div>
                        @elseif($item['exchangeRate'])
                            <div class="small text-muted mt-1">1 EUR = {{ number_format($item['exchangeRate'], 2) }} {{ $item['destination']->currency_code }}</div>
                        @else
                            <div class="small text-warning mt-1"><i class="bi bi-exclamation-triangle me-1"></i>Kurz nedostupný</div>
                        @endif
                    </td>
                @endforeach
            </tr>
            <tr>
                <td class="fw-semibold">Let z Viedne</td>
                @foreach($data as $item)
                    <td class="text-center">{{ $item['destination']->flight_hours }}h</td>
                @endforeach
            </tr>
            <tr>
                <td></td>
                @foreach($data as $item)
                    <td class="text-center">
                        <a href="{{ route('destination.show', $item['destination']->id) }}?month={{ $month }}"
                           class="btn btn-primary btn-sm">
                            <i class="bi bi-info-circle me-1"></i>Detail
                        </a>
                    </td>
                @endforeach
            </tr>
        </tbody>
    </table>
</div>
@endsection

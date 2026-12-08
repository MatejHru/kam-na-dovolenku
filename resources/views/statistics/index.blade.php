@extends('layouts.app')

@section('title', 'Štatistiky')

@section('hero')
<div class="hero text-center">
    <div class="container">
        <h1 class="display-5 fw-bold mb-2"><i class="bi bi-bar-chart-fill me-2"></i>Štatistiky portálu</h1>
        <p class="lead mb-0">Prehľad využívania aplikácie Kam na dovolenku?</p>
    </div>
</div>
@endsection

@section('content')

{{-- 1. Návštevnosť --}}
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card p-4 text-center h-100">
            <div class="display-4 fw-bold text-primary">{{ number_format($totalVisits) }}</div>
            <div class="text-muted mt-2"><i class="bi bi-eye me-1"></i>Celkový počet návštev</div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4 text-center h-100">
            <div class="display-4 fw-bold text-success">{{ number_format($uniqueVisits) }}</div>
            <div class="text-muted mt-2"><i class="bi bi-person-check me-1"></i>Unikátne návštevy (posledných 60 min.)</div>
        </div>
    </div>
</div>

{{-- 2. Návštevnosť podľa dennej doby --}}
<div class="card p-4 mb-4">
    <h5 class="fw-bold mb-4"><i class="bi bi-clock text-primary me-2"></i>Návštevnosť podľa dennej doby</h5>
    <canvas id="timeChart" height="80"></canvas>
</div>

{{-- 3. Čo ľudia hľadajú --}}
<div class="card p-4 mb-4">
    <h5 class="fw-bold mb-4"><i class="bi bi-search text-primary me-2"></i>Čo ľudia hľadajú</h5>
    <div class="table-responsive">
        <table class="table table-hover align-middle" id="searchTable">
            <thead class="table-light">
                <tr>
                    <th class="sortable" data-col="0" style="cursor:pointer">
                        Destinácia <i class="bi bi-arrow-down-up ms-1"></i>
                    </th>
                    <th class="sortable" data-col="1" style="cursor:pointer">
                        Štát <i class="bi bi-arrow-down-up ms-1"></i>
                    </th>
                    <th class="sortable" data-col="2" style="cursor:pointer">
                        Počet vyhľadávaní <i class="bi bi-arrow-down-up ms-1"></i>
                    </th>
                </tr>
            </thead>
            <tbody>
                @forelse($searchedDestinations as $row)
                @if($row->destination)
                <tr>
                    <td>{{ $row->destination->name }}</td>
                    <td>
                        <img src="https://www.geonames.org/flags/x/{{ strtolower($row->destination->country_code) }}.gif"
                             alt="" class="me-1" style="height:16px;">
                        {{ $row->destination->country }}
                    </td>
                    <td><span class="badge bg-primary rounded-pill">{{ $row->views_count }}</span></td>
                </tr>
                @endif
                @empty
                <tr><td colspan="3" class="text-center text-muted">Zatiaľ žiadne vyhľadávania.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 4. Preferencie návštevníkov --}}
<div class="row g-4">
    <div class="col-md-6">
        <div class="card p-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-pie-chart text-primary me-2"></i>Typy dovolenky</h5>
            <canvas id="typesChart"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4">
            <h5 class="fw-bold mb-4"><i class="bi bi-thermometer-half text-primary me-2"></i>Klimatické preferencie</h5>
            <canvas id="tempChart"></canvas>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
// Graf návštevnosti podľa dennej doby
new Chart(document.getElementById('timeChart'), {
    type: 'bar',
    data: {
        labels: {!! json_encode($timeSlots) !!},
        datasets: [{
            label: 'Počet návštev',
            data: {!! json_encode($visitCounts) !!},
            backgroundColor: ['#1a73e8','#34a853','#ea4335','#fbbc04'],
            borderRadius: 8,
        }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true } } }
});

// Graf typov dovolenky
const typeLabels = {!! json_encode(array_keys($typeCounts)) !!};
const typeData   = {!! json_encode(array_values($typeCounts)) !!};
if (typeLabels.length > 0) {
    new Chart(document.getElementById('typesChart'), {
        type: 'doughnut',
        data: {
            labels: typeLabels,
            datasets: [{ data: typeData, backgroundColor: ['#1a73e8','#34a853','#ea4335','#fbbc04','#9c27b0'] }]
        }
    });
}

// Graf klimatických preferencií
const tempMap = { hot: 'Horúco (30°C+)', warm: 'Teplo (20–29°C)', pleasant: 'Príjemne (10–19°C)', any: 'Jedno mi to' };
const tempLabels = {!! json_encode(array_keys($tempCounts)) !!}.map(k => tempMap[k] || k);
const tempData   = {!! json_encode(array_values($tempCounts)) !!};
if (tempLabels.length > 0) {
    new Chart(document.getElementById('tempChart'), {
        type: 'doughnut',
        data: {
            labels: tempLabels,
            datasets: [{ data: tempData, backgroundColor: ['#ea4335','#fbbc04','#34a853','#9e9e9e'] }]
        }
    });
}

// Zoraditeľná tabuľka
let sortDir = {};
document.querySelectorAll('.sortable').forEach(th => {
    th.addEventListener('click', () => {
        const col = parseInt(th.dataset.col);
        sortDir[col] = !sortDir[col];
        const tbody = document.querySelector('#searchTable tbody');
        const rows  = Array.from(tbody.querySelectorAll('tr'));
        rows.sort((a, b) => {
            const aVal = a.cells[col]?.textContent.trim() || '';
            const bVal = b.cells[col]?.textContent.trim() || '';
            // Pri triedení podľa štátu (col=1) druhé kritérium = názov (col=0)
            if (col === 1 && aVal === bVal) {
                const aName = a.cells[0]?.textContent.trim() || '';
                const bName = b.cells[0]?.textContent.trim() || '';
                return aName.localeCompare(bName, 'sk');
            }
            const numA = parseFloat(aVal), numB = parseFloat(bVal);
            if (!isNaN(numA) && !isNaN(numB)) return sortDir[col] ? numA - numB : numB - numA;
            return sortDir[col] ? aVal.localeCompare(bVal, 'sk') : bVal.localeCompare(aVal, 'sk');
        });
        rows.forEach(r => tbody.appendChild(r));
    });
});
</script>
@endpush

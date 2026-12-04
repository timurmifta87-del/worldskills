@extends('layouts.app')

@section('content')
    @include('partials.event-header')

    <div class="mb-3 pt-3 pb-2">
        <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center">
            <h2 class="h4">Room Capacity</h2>
        </div>
    </div>

    @if($chart->isEmpty())
        <p class="text-muted">This event has no sessions yet.</p>
    @else
        <canvas id="capacityChart" height="120"></canvas>
    @endif
@endsection

@push('scripts')
<script src="{{ asset('js/Chart.min.js') }}"></script>
<script>
    (function () {
        var data = @json($chart);
        if (!data.length) return;

        // A7b: если участников больше, чем мест, — столбец красный, иначе зелёный
        var attendeeColors = data.map(function (d) {
            return d.attendees > d.capacity ? 'rgba(220, 53, 69, 0.85)' : 'rgba(40, 167, 69, 0.85)';
        });

        new Chart(document.getElementById('capacityChart'), {
            type: 'bar',
            data: {
                labels: data.map(function (d) { return d.title; }),  // ось X — сессии
                datasets: [
                    {label: 'Attendees', data: data.map(function (d) { return d.attendees; }), backgroundColor: attendeeColors},
                    {label: 'Capacity', data: data.map(function (d) { return d.capacity; }), backgroundColor: 'rgba(0, 123, 255, 0.6)'}
                ]
            },
            options: {
                scales: {
                    xAxes: [{ticks: {autoSkip: false, maxRotation: 60, minRotation: 30}}],
                    yAxes: [{ticks: {beginAtZero: true}, scaleLabel: {display: true, labelString: 'Capacity / attendees'}}]
                },
                legend: {
                    labels: {
                        // легенда "Attendees" зелёная (красный цвет — превышение вместимости)
                        generateLabels: function (chart) {
                            var labels = Chart.defaults.global.legend.labels.generateLabels(chart);
                            labels[0].fillStyle = 'rgba(40, 167, 69, 0.85)';
                            return labels;
                        }
                    }
                }
            }
        });
    })();
</script>
@endpush

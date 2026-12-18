@props(['config'])

{{-- Graf Chart.js – konfigurace se předá jako JSON (escapovaný přes {{ }}), viz resources/js/charts.js --}}
<div {{ $attributes->merge(['class' => 'relative h-56']) }}>
    <canvas data-chart="{{ json_encode($config) }}" role="img"></canvas>
</div>

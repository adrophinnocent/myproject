@php
    $mapStops = collect();

    if ($tour instanceof \App\Models\Tour && isset($tour->routeStops)) {
        $mapStops = $tour->routeStops
            ->where('is_visible', true)
            ->filter(fn ($stop) => $stop->hasCoordinates())
            ->sortBy([['sort_order', 'asc'], ['id', 'asc']])
            ->values();
    }

    $mapWidth = 700;
    $mapHeight = 300;
    $padX = 42;
    $padY = 36;

    if ($mapStops->isNotEmpty()) {
        $latitudes = $mapStops->pluck('latitude')->map(fn ($value) => (float) $value);
        $longitudes = $mapStops->pluck('longitude')->map(fn ($value) => (float) $value);

        $minLat = $latitudes->min();
        $maxLat = $latitudes->max();
        $minLng = $longitudes->min();
        $maxLng = $longitudes->max();

        if (abs($maxLat - $minLat) < 0.0001) {
            $minLat -= 0.05;
            $maxLat += 0.05;
        }

        if (abs($maxLng - $minLng) < 0.0001) {
            $minLng -= 0.05;
            $maxLng += 0.05;
        }

        $points = $mapStops->map(function ($stop) use ($minLat, $maxLat, $minLng, $maxLng, $mapWidth, $mapHeight, $padX, $padY) {
            $x = $padX + (((float) $stop->longitude - $minLng) / ($maxLng - $minLng)) * ($mapWidth - (2 * $padX));
            $y = $padY + (($maxLat - (float) $stop->latitude) / ($maxLat - $minLat)) * ($mapHeight - (2 * $padY));

            return ['x' => round($x, 2), 'y' => round($y, 2), 'stop' => $stop];
        })->values();
    }
@endphp

@if($mapStops->isNotEmpty())
<div class="route-map-block">
    <div class="route-map-heading">
        <span class="route-map-kicker">Route at a glance</span>
        <h3>Route Map</h3>
        <p>Numbered stops follow the saved itinerary order. The line is a schematic connection, not a road routing.</p>
    </div>

    <svg viewBox="0 0 {{ $mapWidth }} {{ $mapHeight }}" width="100%" height="300" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Static route map">
        <rect x="0" y="0" width="{{ $mapWidth }}" height="{{ $mapHeight }}" fill="#faf7f0" stroke="#e7e0d2" stroke-width="1"/>
        @for($x = 70; $x < $mapWidth; $x += 70)
            <line x1="{{ $x }}" y1="0" x2="{{ $x }}" y2="{{ $mapHeight }}" stroke="#efe9dc" stroke-width="1"/>
        @endfor
        @for($y = 60; $y < $mapHeight; $y += 60)
            <line x1="0" y1="{{ $y }}" x2="{{ $mapWidth }}" y2="{{ $y }}" stroke="#efe9dc" stroke-width="1"/>
        @endfor

        @if($points->count() > 1)
            <polyline
                points="{{ $points->map(fn ($point) => $point['x'].','.$point['y'])->implode(' ') }}"
                fill="none"
                stroke="#D4AF37"
                stroke-width="3"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
        @endif

        @foreach($points as $index => $point)
            <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="11" fill="#0a0703" stroke="#D4AF37" stroke-width="2"/>
            <text x="{{ $point['x'] }}" y="{{ $point['y'] }}" dy="3.5" text-anchor="middle" font-family="Helvetica, Arial, sans-serif" font-size="10" font-weight="bold" fill="#D4AF37">{{ $index + 1 }}</text>
        @endforeach

        <text x="{{ $mapWidth - 10 }}" y="{{ $mapHeight - 10 }}" text-anchor="end" font-family="Helvetica, Arial, sans-serif" font-size="8" fill="#8a8378">Schematic route. Coordinates © OpenStreetMap contributors.</text>
    </svg>

    <table class="route-map-legend">
        @foreach($mapStops as $index => $stop)
            <tr>
                <td class="route-map-number">{{ $index + 1 }}</td>
                <td class="route-map-name">{{ $stop->title }}</td>
                <td class="route-map-day">
                    @if($stop->day_number !== null)
                        Day {{ $stop->day_number }}
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
</div>
@endif

{{-- Tableau de bord StudioDesk : trois chiffres, une courbe mensuelle, les derniers prospects. --}}
<div>
@can('view crm leads')
@php
    $lead = \VentureDrake\LaravelCrm\Models\Lead::class;
    $open = $lead::whereNull('converted_at')->count();
    $converted = $lead::whereNotNull('converted_at')->count();
    $months = [];
    for ($i = 5; $i >= 0; $i--) {
        $d = now()->startOfMonth()->subMonths($i);
        $months[$d->format('m/Y')] = $lead::whereBetween('created_at', [$d, $d->copy()->endOfMonth()])->count();
    }
@endphp
<p style="font:400 clamp(24px,3vw,38px)/1.3 Georgia,serif;border-bottom:2px solid #000;padding-bottom:24px">{{ __('laravel-crm::studio.summary', ['open' => $open, 'new' => end($months), 'converted' => $converted]) }}</p>
<h2 style="margin:32px 0 12px">{{ __('laravel-crm::studio.chart') }}</h2>
<div style="display:flex;align-items:flex-end;gap:12px;height:200px;border-bottom:1px solid #000">@foreach($months as $n)<div style="flex:1;background:#000;height:{{ 100 * $n / max(1, max($months)) }}%"></div>@endforeach</div>
<div style="display:flex;gap:12px">@foreach($months as $m => $n)<span style="flex:1;text-align:center">{{ $m }} : {{ $n }}</span>@endforeach</div>
<h2 style="margin:32px 0 12px">{{ __('laravel-crm::studio.latest') }}</h2>
@forelse($lead::latest()->take(8)->get() as $item)
    <a href="{{ route('laravel-crm.leads.show', $item) }}" style="display:flex;justify-content:space-between;gap:16px;border-bottom:1px solid #000;padding:12px 0"><span>{{ $item->title }}</span><span>{{ $item->created_at->format('d/m/Y') }}</span></a>
@empty
    <p>{{ __('laravel-crm::studio.empty') }}</p>
@endforelse
@endcan
</div>

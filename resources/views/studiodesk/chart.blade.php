<h1>{{ __('laravel-crm::studio.chart') }}</h1>
<div class="bars">@foreach($months as $n)<div style="height:{{ 100 * $n / max(1, max($months)) }}%"></div>@endforeach</div>
<div class="row">@foreach($months as $m => $n)<span>{{ $m }}<br><b>{{ $n }}</b></span>@endforeach</div>

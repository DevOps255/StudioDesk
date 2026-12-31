<h1>{{ __('laravel-crm::landing.space') }}</h1>
@forelse($leads as $lead)
  <p style="border-top:1px solid #000;padding-top:16px"><b>{{ $lead->title }}</b>, {{ $lead->created_at->format('d/m/Y') }}<br>{{ __($lead->converted_at ? 'laravel-crm::landing.accepted' : 'laravel-crm::landing.review') }}</p>
@empty
  <p>{{ __('laravel-crm::studio.none') }}</p>
@endforelse
<p><a href="{{ route('studio.home') }}#contact">{{ __('laravel-crm::landing.start') }}</a></p>
<form method="post" action="{{ route('studio.logout') }}">@csrf<button>{{ __('laravel-crm::landing.logout') }}</button></form>

<h1>{{ __('laravel-crm::landing.signup') }}</h1>
<div class="box">
  @if($errors->any()) <p role="alert">{{ $errors->first() }}</p> @endif
  <form method="post" action="{{ route('studio.register') }}">@csrf
    <label>{{ __('laravel-crm::studio.name') }}<input name="name" value="{{ old('name') }}" required></label>
    <label>E-mail<input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>{{ __('laravel-crm::studio.password') }}<input type="password" name="password" minlength="8" required></label>
    <label>{{ __('laravel-crm::landing.again') }}<input type="password" name="password_confirmation" required></label>
    <label>{{ __('laravel-crm::studio.project') }}<textarea name="message" rows="4" required>{{ old('message', request('offre') ? request('offre').' : ' : '') }}</textarea></label>
    <input name="site" tabindex="-1" autocomplete="off" hidden>
    <button>{{ __('laravel-crm::landing.signup') }}</button>
  </form>
</div>

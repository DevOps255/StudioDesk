<div class="box">
  <h2>{{ __('laravel-crm::studio.login') }}</h2>
  <form wire:submit="login">
    <label>E-mail<input type="email" wire:model="email" required></label>
    <label>{{ __('laravel-crm::studio.password') }}<input type="password" wire:model="password" required></label>
    @error('email') <p role="alert">{{ $message }}</p> @enderror
    <p><input type="checkbox" wire:model="remember" style="display:inline;width:auto"> {{ __('laravel-crm::studio.remember') }}</p>
    <button>{{ __('laravel-crm::studio.login') }}</button>
  </form>
</div>

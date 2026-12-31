{{-- Page d'accueil, reprise du plan de Titan : accroche, services, offres, méthode, questions, contact. --}}
<style>.cta{display:inline-block;border:2px solid #000;padding:12px 24px;margin:0 8px 8px 0;text-decoration:none}.full{background:#000;color:#fff}.cols{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:24px}section{border-top:2px solid #000;padding:40px 0}</style>
<h1>{{ __('laravel-crm::studio.hero') }}</h1>
<p style="margin-bottom:48px"><a class="cta full" href="#contact">{{ __('laravel-crm::landing.start') }}</a><a class="cta" href="{{ route('studio.register') }}">{{ __('laravel-crm::landing.signup') }}</a></p>
<section id="services"><h2>Services</h2><div class="cols">@foreach(__('laravel-crm::landing.services') as [$t, $d])<div><h3>{{ $t }}</h3><p>{{ $d }}</p></div>@endforeach</div></section>
<section id="offres"><h2>{{ __('laravel-crm::landing.offers') }}</h2><div class="cols">@foreach(__('laravel-crm::landing.plans') as [$t, $d])<div style="border:1px solid #000;padding:20px"><h3>{{ $t }}</h3><p>{{ $d }}</p><a class="cta" href="{{ route('studio.register', ['offre' => $t]) }}">{{ __('laravel-crm::landing.choose') }}</a></div>@endforeach</div></section>
<section><h2>{{ __('laravel-crm::studio.method') }}</h2><ol>@foreach(__('laravel-crm::studio.steps') as [$t, $d])<li><b>{{ $t }}</b> : {{ $d }}</li>@endforeach</ol></section>
<section><h2>{{ __('laravel-crm::studio.faq') }}</h2>@foreach(__('laravel-crm::studio.questions') as [$q, $a])<details style="padding:8px 0"><summary>{{ $q }}</summary><p>{{ $a }}</p></details>@endforeach</section>
<section id="contact"><h2>{{ __('laravel-crm::studio.title') }}</h2>
<div class="box">
  @if(session('sent')) <p role="status">{{ __('laravel-crm::studio.sent') }}</p> @endif
  @if($errors->any()) <p role="alert">{{ $errors->first() }}</p> @endif
  <form method="post" action="{{ route('studio.contact') }}">@csrf
    <label>{{ __('laravel-crm::studio.name') }}<input name="name" value="{{ old('name') }}" required></label>
    <label>E-mail<input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>{{ __('laravel-crm::studio.project') }}<textarea name="message" rows="5" required>{{ old('message') }}</textarea></label>
    <input name="site" tabindex="-1" autocomplete="off" hidden>
    <button>{{ __('laravel-crm::studio.send') }}</button>
  </form>
</div></section>

<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\HtmlString;
use VentureDrake\LaravelCrm\Models\Lead;


$page = fn (string $view, array $data = []) => view('laravel-crm::layouts.auth', [
    'slot' => new HtmlString(view("laravel-crm::studiodesk.$view", $data)->render()),
]);

Route::middleware('web')->group(function () use ($page) {
    Route::get('/', fn () => $page('home'))->name('studio.home');

    // Le formulaire public crée un prospect dans le CRM. Limité à 5 envois par minute.
    Route::post('contact', function (Request $request) {
        $data = $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|max:150',
            'message' => 'required|max:2000',
        ]);
        // Champ piège : seuls les robots le remplissent.
        if (! $request->filled('site')) {
            Lead::create([
                'title' => 'Site web : '.$data['name'],
                'description' => $data['email']."\n\n".$data['message'],
            ]);
        }
        return back()->with('sent', true);
    })->middleware('throttle:5,1')->name('studio.contact');

    Route::get('inscription', fn () => $page('register'))->name('studio.register');

    // L'inscription crée un compte client, sans accès au CRM, et sa première demande.
    Route::post('inscription', function (Request $request) {
        $model = config('auth.providers.users.model');
        $data = $request->validate([
            'name' => 'required|max:100',
            'email' => ['required', 'email', 'max:150', 'unique:'.$model, \Illuminate\Validation\Rule::notIn([config('laravel-crm.crm_owner')])],
            'password' => 'required|min:8|confirmed',
            'message' => 'required|max:2000',
            'site' => 'prohibited',
        ]);
        $user = $model::create(['name' => $data['name'], 'email' => $data['email'], 'password' => \Illuminate\Support\Facades\Hash::make($data['password'])]);
        auth()->login($user);
        $request->session()->regenerate();
        Lead::create(['title' => 'Inscription : '.$data['name'], 'description' => $data['email']."\n\n".$data['message']]);

        return redirect()->route('studio.space');
    })->middleware('throttle:5,1');

    // Espace client : uniquement les demandes envoyées depuis ce compte.
    Route::get('espace', function () use ($page) {
        if (! auth()->check()) {
            return redirect()->guest(route('laravel-crm.login'));
        }

        return $page('space', ['leads' => Lead::where('user_created_id', auth()->id())->latest()->get()]);
    })->name('studio.space');

    Route::post('deconnexion', function (Request $request) {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('studio.home');
    })->name('studio.logout');

    // Prospects des six derniers mois, réservé aux utilisateurs du CRM.
    Route::get('suivi', function () use ($page) {
        if (! auth()->check()) {
            return redirect()->route('laravel-crm.login');
        }
        abort_unless(auth()->user()->crm_access, 403);
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $d = now()->startOfMonth()->subMonths($i);
            $months[$d->format('m/Y')] = Lead::whereBetween('created_at', [$d, $d->copy()->endOfMonth()])->count();
        }
        return $page('chart', compact('months'));
    });
});

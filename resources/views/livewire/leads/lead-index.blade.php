{{-- Liste des prospects StudioDesk : répartition par étape, filtres, puis une ligne par prospect. --}}
<div>
    <header style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:end;gap:16px;border-bottom:2px solid #000;padding-bottom:16px">
        <h1 style="font-size:48px">{{ ucfirst(__('laravel-crm::lang.leads')) }}</h1>
        @can('create crm leads')
            <a href="{{ route('laravel-crm.leads.create') }}" style="background:#000;color:#fff;padding:10px 20px">{{ ucfirst(__('laravel-crm::lang.create_lead')) }}</a>
        @endcan
    </header>

    @php
        $stages = \VentureDrake\LaravelCrm\Models\Lead::with('pipelineStage')->whereNull('converted_at')->get()
            ->countBy(fn ($l) => $l->pipelineStage->name ?? __('laravel-crm::studio.nostage'));
    @endphp
    <section style="margin:24px 0">
        @foreach($stages as $stage => $count)
            <div style="display:grid;grid-template-columns:160px 1fr 40px;gap:12px;margin:4px 0">
                <span>{{ $stage }}</span>
                <span style="background:#000;width:{{ 100 * $count / $stages->max() }}%"></span>
                <span>{{ $count }}</span>
            </div>
        @endforeach
    </section>

    <input type="search" wire:model.live.debounce="search" placeholder="{{ __('laravel-crm::studio.search') }}" style="width:100%;border:1px solid #000;padding:12px">

    <details wire:ignore.self style="border:1px solid #000;border-top:0;padding:12px">
        <summary>{{ __('laravel-crm::studio.filters') }} ({{ $filterCount }})</summary>
        <div style="display:flex;flex-wrap:wrap;gap:32px;padding-top:12px">
            @foreach(['user_id' => $users, 'label_id' => $labels, 'lead_source_id' => $leadSources] as $field => $options)
                <fieldset>
                    <legend><b>{{ __('laravel-crm::studio.'.$field) }}</b></legend>
                    @foreach($options as $option)
                        <label style="display:block"><input type="checkbox" wire:model.live="{{ $field }}" value="{{ $option->id }}"> {{ $option->name }}</label>
                    @endforeach
                </fieldset>
            @endforeach
        </div>
        <button type="button" wire:click="clear" style="text-decoration:underline">{{ __('laravel-crm::studio.reset') }}</button>
    </details>

    <p style="margin:16px 0">
        <button type="button" wire:click="$set('sortBy', {column: 'created_at', direction: 'desc'})" style="text-decoration:underline">{{ __('laravel-crm::studio.newest') }}</button>
        &nbsp;
        <button type="button" wire:click="$set('sortBy', {column: 'title', direction: 'asc'})" style="text-decoration:underline">{{ __('laravel-crm::studio.bytitle') }}</button>
    </p>

    @forelse($leads as $lead)
        <article wire:key="lead-{{ $lead->id }}" style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:16px;border-top:1px solid #000;padding:16px 0">
            <div>
                @can('view crm leads')
                    <a href="{{ route('laravel-crm.leads.show', $lead) }}" style="font:400 24px Georgia,serif">{{ $lead->title }}</a>
                @endcan
                <div>{{ collect([$lead->lead_id, $lead->person->name ?? null, $lead->organization->name ?? null])->filter()->join(', ') }}</div>
                <div>{{ collect([$lead->pipelineStage->name ?? null, $lead->leadSource->name ?? null])->merge($lead->labels->pluck('name'))->filter()->join(', ') }}</div>
                <div>{{ $lead->ownerUser->name ?? ucfirst(__('laravel-crm::lang.unallocated')) }}, {{ $lead->created_at->format('d/m/Y') }}</div>
            </div>
            <div style="text-align:right">
                <div style="font:400 24px Georgia,serif">{{ crm_money($lead->amount, $lead->currency) }}</div>
                @can('edit crm leads')
                    <a href="{{ route('laravel-crm.deals.create', ['model' => 'lead', 'id' => $lead->id]) }}" style="text-decoration:underline">{{ ucfirst(__('laravel-crm::lang.convert')) }}</a>
                    &nbsp;
                    <a href="{{ route('laravel-crm.leads.edit', $lead) }}" style="text-decoration:underline">{{ ucfirst(__('laravel-crm::lang.edit')) }}</a>
                @endcan
                @can('delete crm leads')
                    &nbsp;
                    <button type="button" wire:click="delete({{ $lead->id }})" wire:confirm="{{ __('laravel-crm::studio.confirm') }}" style="text-decoration:underline">{{ ucfirst(__('laravel-crm::lang.delete')) }}</button>
                @endcan
            </div>
        </article>
    @empty
        <p>{{ __('laravel-crm::studio.empty') }}</p>
    @endforelse

    {{ $leads->links() }}
</div>

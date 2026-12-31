{{-- Liste commune aux affaires, contacts et entreprises. Reçoit $module et $rows. --}}
@php
    $one = ['deals' => 'deal', 'people' => 'person', 'organizations' => 'organization'][$module];
    $title = $module === 'deals' ? 'title' : 'name';
    $link = 'text-decoration:underline';
@endphp
<div>
    <header style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:end;gap:16px;border-bottom:2px solid #000;padding-bottom:16px">
        <h1 style="font-size:48px">{{ ucfirst(__('laravel-crm::lang.'.$module)) }}</h1>
        @can('create crm '.$module)
            <span>
                @if(Route::has("laravel-crm.$module.import"))<a href="{{ route("laravel-crm.$module.import") }}" style="{{ $link }}">{{ ucfirst(__('laravel-crm::lang.import_'.$module)) }}</a> &nbsp; @endif
                <a href="{{ route("laravel-crm.$module.create") }}" style="background:#000;color:#fff;padding:10px 20px">{{ ucfirst(__('laravel-crm::lang.create_'.$one)) }}</a>
            </span>
        @endcan
    </header>

    @include('laravel-crm::studiodesk.toolbar')

    @forelse($rows as $row)
        <article wire:key="{{ $one }}-{{ $row->id }}" style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:16px;border-top:1px solid #000;padding:16px 0">
            <div>
                @can('view crm '.$module)
                    <a href="{{ route("laravel-crm.$module.show", $row) }}" style="font:400 24px Georgia,serif">{{ $row->{$title} }}</a>
                @endcan
                @if($module === 'deals')
                    <div>{{ collect([$row->pipelineStage->name ?? null, $row->created_at->format('d/m/Y')])->filter()->join(', ') }}</div>
                @elseif($module === 'people')
                    <div>{{ collect([$row->primaryEmail?->address, $row->primaryPhone?->number])->filter()->join(', ') }}</div>
                @endif
                @if($module !== 'deals')
                    <div>{{ ucfirst(__('laravel-crm::lang.open_deals')) }} : {{ $row->open_deals_count }}, {{ __('laravel-crm::lang.won_deals') }} : {{ $row->won_deals_count }}, {{ __('laravel-crm::lang.lost_deals') }} : {{ $row->lost_deals_count }}</div>
                @endif
                <div>{{ $row->labels->pluck('name')->join(', ') }}</div>
            </div>
            <div style="text-align:right">
                @if($module === 'deals')
                    <div style="font:400 24px Georgia,serif">{{ crm_money($row->amount, $row->currency) }}</div>
                @endif
                @can('edit crm '.$module)
                    @if($module === 'deals')
                        @if($row->closed_at)
                            <button type="button" wire:click="reopen({{ $row->id }})" style="{{ $link }}">{{ ucfirst(__('laravel-crm::lang.reopen')) }}</button>
                        @else
                            <button type="button" wire:click="won({{ $row->id }})" style="{{ $link }}">{{ ucfirst(__('laravel-crm::lang.won')) }}</button> &nbsp;
                            <button type="button" wire:click="lost({{ $row->id }})" style="{{ $link }}">{{ ucfirst(__('laravel-crm::lang.lost')) }}</button>
                        @endif
                        &nbsp;
                    @endif
                    <a href="{{ route("laravel-crm.$module.edit", $row) }}" style="{{ $link }}">{{ ucfirst(__('laravel-crm::lang.edit')) }}</a>
                @endcan
                @can('delete crm '.$module)
                    &nbsp;
                    <button type="button" wire:click="delete({{ $row->id }})" wire:confirm="{{ $module === 'deals' ? __('laravel-crm::studio.confirm') : ($row->deleteWarning() ?: __('laravel-crm::studio.confirm')) }}" style="{{ $link }}">{{ ucfirst(__('laravel-crm::lang.delete')) }}</button>
                @endcan
            </div>
        </article>
    @empty
        <p>{{ __('laravel-crm::studio.none') }}</p>
    @endforelse

    {{ $rows->links() }}
</div>

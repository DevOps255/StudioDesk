{{-- Liste commune aux devis, factures et commandes. Reçoit $module, $one et $rows. --}}
@php($link = 'text-decoration:underline')
<div>
    <header style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:end;gap:16px;border-bottom:2px solid #000;padding-bottom:16px">
        <h1 style="font-size:48px">{{ ucfirst(__('laravel-crm::lang.'.$module)) }}</h1>
        @can('create crm '.$module)
            <a href="{{ route("laravel-crm.$module.create") }}" style="background:#000;color:#fff;padding:10px 20px">{{ ucfirst(__('laravel-crm::lang.create_'.$one)) }}</a>
        @endcan
    </header>

    @include('laravel-crm::studiodesk.toolbar', ['title' => 'title'])

    @forelse($rows as $row)
        @php
            $check = '\\VentureDrake\\LaravelCrm\\Http\\Helpers\\CheckAmount\\';
            $ok = $module === 'invoices' || (($check.'subTotal')($row) && ($check.'total')($row) && ($module !== 'orders' || ($check.'tax')($row)));
            $editable = $module !== 'invoices' || (! $row->xeroInvoice && $row->amount_paid <= 0);
            $args = ['model' => $one, 'id' => $row->id];
        @endphp
        <article wire:key="{{ $one }}-{{ $row->id }}" style="display:flex;flex-wrap:wrap;justify-content:space-between;gap:16px;border-top:1px solid #000;padding:16px 0">
            <div>
                @can('view crm '.$module)
                    <a href="{{ route("laravel-crm.$module.show", $row) }}" style="font:400 24px Georgia,serif">{{ $row->title ?: $row->{$one.'_id'} }}</a>
                @endcan
                <div>{{ collect([$row->{$one.'_id'}, $row->organization->name ?? null, $row->person->name ?? null])->filter()->join(', ') }}</div>
                <div>{{ collect($row->labels)->pluck('name')->join(', ') }}</div>
                @if($module === 'quotes' && $row->accepted_at) <b>{{ ucfirst(__('laravel-crm::lang.accepted')) }}</b> @endif
                @if($module === 'quotes' && $row->rejected_at) <b>{{ ucfirst(__('laravel-crm::lang.rejected')) }}</b> @endif
                @if($module === 'invoices' && $row->fully_paid_at) <b>{{ ucfirst(__('laravel-crm::lang.paid')) }}</b> @endif
            </div>
            <div style="text-align:right">
                <div style="font:400 24px Georgia,serif">{{ crm_money($row->total, $row->currency) }}</div>
                @unless($ok) <p role="alert">{{ __('laravel-crm::studio.amounts') }}</p> @endunless
                @if($ok && ($module === 'invoices' || ($module === 'quotes' && ! $row->order)))
                    <button type="button" wire:click="$dispatch('{{ $one }}-send', { id: {{ $row->id }} })" style="{{ $link }}">{{ ucfirst(__('laravel-crm::lang.send')) }}</button>
                @endif
                @if($module === 'invoices' && ! $row->xeroInvoice && ! $row->fully_paid_at)
                    <livewire:crm-invoice-pay :key="'invoice-pay-'.$row->id" :invoice="$row" />
                @endif
                @if($module === 'quotes' && $ok && $row->accepted_at && ! $row->orderComplete())
                    @can('create crm orders') <a href="{{ route('laravel-crm.orders.create', $args) }}" style="{{ $link }}">{{ ucfirst(__('laravel-crm::lang.create_order')) }}</a> @endcan
                @endif
                @if($module === 'orders' && $ok)
                    @can('edit crm orders')
                        @unless($row->invoiceComplete()) <a href="{{ route('laravel-crm.invoices.create', $args) }}" style="{{ $link }}">{{ ucfirst(__('laravel-crm::lang.invoice')) }}</a> @endunless
                        @unless($row->deliveryComplete())
                            <a href="{{ route('laravel-crm.deliveries.create', $args) }}" style="{{ $link }}">{{ ucfirst(__('laravel-crm::lang.delivery')) }}</a>
                            <a href="{{ route('laravel-crm.purchase-orders.create', $args) }}" style="{{ $link }}">{{ ucfirst(__('laravel-crm::lang.purchase')) }}</a>
                        @endunless
                    @endcan
                @endif
                @if($ok) @can('view crm '.$module)
                    <a href="{{ route("laravel-crm.$module.preview", $row) }}" target="_blank" style="{{ $link }}">{{ ucfirst(__('laravel-crm::lang.preview')) }}</a>
                    <a href="{{ route("laravel-crm.$module.download", $row) }}" style="{{ $link }}">{{ ucfirst(__('laravel-crm::lang.download')) }}</a>
                @endcan
                @endif
                @can('edit crm '.$module)
                    @if($module === 'quotes')
                        @if($row->accepted_at)
                            @unless($row->hasOrders()) <button type="button" wire:click="unaccept({{ $row->id }})" style="{{ $link }}">{{ ucfirst(__('laravel-crm::lang.unaccept')) }}</button> @endunless
                        @elseif($row->rejected_at)
                            <button type="button" wire:click="unreject({{ $row->id }})" style="{{ $link }}">{{ ucfirst(__('laravel-crm::lang.unreject')) }}</button>
                        @else
                            <button type="button" wire:click="accept({{ $row->id }})" style="{{ $link }}">{{ ucfirst(__('laravel-crm::lang.accept')) }}</button>
                            <button type="button" wire:click="reject({{ $row->id }})" style="{{ $link }}">{{ ucfirst(__('laravel-crm::lang.reject')) }}</button>
                        @endif
                    @endif
                    @if($editable && ! ($module === 'quotes' && $row->isLocked()))
                        <a href="{{ route("laravel-crm.$module.edit", $row) }}" style="{{ $link }}">{{ ucfirst(__('laravel-crm::lang.edit')) }}</a>
                    @endif
                @endcan
                @can('delete crm '.$module)
                    @if($module === 'invoices' ? $editable : ! $row->deleteBlockedReason())
                        <button type="button" wire:click="delete({{ $row->id }})" wire:confirm="{{ __('laravel-crm::studio.confirm') }}" style="{{ $link }}">{{ ucfirst(__('laravel-crm::lang.delete')) }}</button>
                    @endif
                @endcan
            </div>
        </article>
    @empty
        <p>{{ __('laravel-crm::studio.none') }}</p>
    @endforelse

    @if($module !== 'orders')
        @if($module === 'quotes') <livewire:crm-quote-send type="menu-item" /> @else <livewire:crm-invoice-send type="menu-item" /> @endif
    @endif
    {{ $rows->links() }}
</div>

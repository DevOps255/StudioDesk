    <input type="search" wire:model.live.debounce="search" placeholder="{{ __('laravel-crm::studio.search') }}" style="width:100%;border:1px solid #000;padding:12px;margin-top:24px">
    <details wire:ignore.self style="border:1px solid #000;border-top:0;padding:12px">
        <summary>{{ __('laravel-crm::studio.filters') }} ({{ $filterCount }})</summary>
        <div style="display:flex;flex-wrap:wrap;gap:32px;padding-top:12px">
            @foreach(['user_id' => $users, 'label_id' => $labels] as $field => $options)
                <fieldset>
                    <legend><b>{{ __('laravel-crm::studio.'.$field) }}</b></legend>
                    @foreach($options as $option)
                        <label style="display:block"><input type="checkbox" wire:model.live="{{ $field }}" value="{{ $option->id }}"> {{ $option->name }}</label>
                    @endforeach
                </fieldset>
            @endforeach
        </div>
        <button type="button" wire:click="clear" style="{{ $link }}">{{ __('laravel-crm::studio.reset') }}</button>
    </details>
    <p style="margin:16px 0">
        <button type="button" wire:click="$set('sortBy', {column: 'created_at', direction: 'desc'})" style="{{ $link }}">{{ __('laravel-crm::studio.newest') }}</button> &nbsp;
        <button type="button" wire:click="$set('sortBy', {column: '{{ $title }}', direction: 'asc'})" style="{{ $link }}">{{ __('laravel-crm::studio.bytitle') }}</button>
    </p>

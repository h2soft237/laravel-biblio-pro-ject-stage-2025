<div class="dropdown">
    <a class="btn btn-secondary dropdown-toggle" href="#" role="button" id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        {{ __('Language') }}
    </a>

    <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
        <a class="dropdown-item" href="#" wire:click="setLocale('en')">{{ __('English') }}</a>
        <a class="dropdown-item" href="#" wire:click="setLocale('fr')">{{ __('French') }}</a>
    </div>
</div>


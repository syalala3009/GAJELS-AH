@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand name="SMK Tunas Media" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-10 items-center justify-center">
            <img src="{{ asset('logo/logoTM.png') }}" alt="Logo SMK Tunas Media" class="size-10 object-contain" />
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand name="SMK Tunas Media" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-10 items-center justify-center">
            <img src="{{ asset('logo/logoTM.png') }}" alt="Logo SMK Tunas Media" class="size-10 object-contain" />
        </x-slot>
    </flux:brand>
@endif

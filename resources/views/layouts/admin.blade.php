<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SBM') }} - Admin</title>
    @include('partials.head')
</head>
<body class="min-h-screen bg-gray-50">
  
    <flux:header class="lg:hidden">
        <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />
        <flux:spacer />
        <flux:brand logo="{{ asset('logo/logoTM.png') }}" name="SBM" class="dark:hidden" />
        <flux:brand logo="{{ asset('logo/logoTM.png') }}" name="SBM" class="hidden dark:flex" />
        <flux:spacer />
    </flux:header>

    <flux:main>
        {{ $slot }}
    </flux:main>

    <livewire:actions.logout />
</body>
</html>

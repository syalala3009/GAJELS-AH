<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>{{ $title ?? config('app.name') }}</title>

<link rel="icon" href="{{ asset('logo/logoTM.png') }}" type="image/png">
<link rel="apple-touch-icon" href="{{ asset('logo/logoTM.png') }}">

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

@vite(['resources/css/app.css', 'resources/js/app.js'])
@livewireStyles
@fluxAppearance

<style>
    /* ✅ PRESERVE CUSTOM CURSOR - Global cursor styles */
    html, body {
        cursor: auto !important;
    }
    
    * {
        cursor: inherit;
    }
    
    /* Cursor pointer untuk elemen interaktif */
    a, button, [role="button"], input, textarea, select, [onclick], .cursor-pointer {
        cursor: pointer;
    }
    
    /* Custom avatar light style */
    [data-flux-avatar] {
        background-color: #e4e4e7 !important; /* zinc-200 */
        color: #18181b !important; /* zinc-900 */
    }
    
    /* Light theme for dropdown menu */
    [data-flux-menu] {
        background-color: #ffffff !important; /* white */
        color: #18181b !important; /* zinc-900 */
        border: 1px solid #e4e4e7 !important; /* zinc-200 */
    }
    
    [data-flux-menu-item] {
        color: #18181b !important; /* zinc-900 */
    }
    
    [data-flux-menu-item]:hover {
        background-color: #f4f4f5 !important; /* zinc-100 */
    }
    
    [data-flux-menu-separator] {
        background-color: #e4e4e7 !important; /* zinc-200 */
    }
    
    @media print {
        .print\:hidden {
            display: none !important;
        }
        @page {
            margin: 1cm;
        }
    }
</style>

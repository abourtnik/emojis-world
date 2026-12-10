<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | {{config('app.name')}}</title>
    <meta name="description" content="@yield('description')"/>
    <meta name="language" content="{{ str_replace('_', '-', app()->getLocale()) }}" />
    <meta name="copyright" content="{{config('app.url')}}" />
    <meta name="author" content="Anton Bourtnik" />

    <meta name="theme-color" content="#FAB42E">
    <meta name="msapplication-navbutton-color" content="#FAB42E">
    <meta name="apple-mobile-web-app-status-bar-style" content="#FAB42E">

    <meta property="og:site_name" content="{{config('app.name')}}" />
    <meta property="og:url" content="{{url()->full()}}" />
    <meta property="og:title" content="@yield('title') - {{config('app.name')}}" />
    <meta property="og:description" content="@yield('description')" />
    <meta property="og:image" content="@yield('image', asset('images/logo.png'))">
    <meta property="og:locale" content="{{ str_replace('_', '-', app()->getLocale()) }}" />

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link rel="icon" href="{{asset('favicon.ico')}}" sizes="any">
    <link rel="apple-touch-icon" href="{{asset('icons/apple-touch-icon.png')}}">
    <link rel="canonical" href="{{ url()->current() }}">

    @if ($showStatistics)
    <script defer src="https://cloud.umami.is/script.js" data-website-id="b72c51a9-871d-4dd2-a951-ade554a3be31"></script>
    @endif

    @if ($showAds)
        <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-3386885268137177" crossorigin="anonymous"></script>
    @endif

    {{-- @viteReactRefresh--}}
    @vite(['resources/js/app.ts'])
</head>
<body class="bg-gray-200 min-h-screen flex flex-col">
    @yield('content')
    <footer class="h-20 sm:h-12 bg-white flex flex-col sm:flex-row gap-3 items-center justify-center sm:justify-between p-3 border-t border-gray-300">
        <div class="flex items-center gap-2">
            <p class="text-xs text-gray-500">Made with ❤️ by <a class="text-blue-500" href="https://github.com/abourtnik">Anton Bourtnik</a> </p>
            <span>•</span>
            <a href="https://www.paypal.com/donate?hosted_button_id=NVFWWQRU79TNW" target="_blank" class="bg-[#0079c1] px-2.5 py-1 text-white font-medium rounded-lg text-xs flex items-center gap-1 focus:ring-4 focus:outline-none">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 640" class="h-5 w-5 fill-current text-white">
                    <path d="M239.9 359.9C236.4 379.1 222.5 468.6 218.4 493.9C218.1 495.7 217.4 496.4 215.4 496.4L140.8 496.4C133.2 496.4 127.7 489.8 128.7 482.5L187.3 110.6C188.8 101 197.4 93.7 207.3 93.7C359.6 93.7 372.4 90 411.3 105.1C471.4 128.4 476.9 184.6 455.3 245.4C433.8 308 382.8 334.9 315.2 335.7C271.8 336.4 245.7 328.7 239.9 359.9zM485.6 216C483.8 214.7 483.1 214.2 482.6 217.3C480.6 228.7 477.5 239.8 473.8 250.9C433.9 364.7 323.3 354.8 269.3 354.8C263.2 354.8 259.2 358.1 258.4 364.2C235.8 504.6 231.3 533.9 231.3 533.9C230.3 541 234.8 546.8 241.9 546.8L305.4 546.8C314 546.8 321.1 540.5 322.8 531.9C323.5 526.5 321.7 538 337.2 440.6C341.8 418.6 351.5 420.9 366.5 420.9C437.5 420.9 492.9 392.1 509.4 308.6C515.9 273.8 514 237.2 485.6 216z"/>
                </svg>
                <span>Donate</span>
            </a>
        </div>
        <p class="text-xs text-gray-500">Copyright © {{date('Y')}} EmojisWorld - All Rights Reserved</p>
    </footer>
</body>
</html>

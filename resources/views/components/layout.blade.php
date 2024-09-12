<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel Job Board</title>
        <script src="{{ asset('tailwindcss.css') }}"></script>
        <script src="{{asset('alpine.min.js')}}" defer></script>

    
        
    </head>
    <body class="antialiased">
        {{ $slot }}
    </body>
</html>

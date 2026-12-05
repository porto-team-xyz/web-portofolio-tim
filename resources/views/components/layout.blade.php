<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>CodeUnity</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="relative flex min-h-screen flex-col overflow-x-hidden">

    <div class="pointer-events-none fixed inset-0 -z-10 overflow-hidden" aria-hidden="true">
        <div class="absolute -left-36 -top-36 size-140 rounded-full bg-glow-purple opacity-30 blur-[90px]"></div>
        <div class="absolute -right-44 top-[60%] size-140 rounded-full bg-glow-teal opacity-25 blur-[100px]"></div>
    </div>

    <x-navbar/>

    <div id="main" class="flex-1">
        {{ $slot }}
    </div>
    
    <x-footer/>
</body>
</html>
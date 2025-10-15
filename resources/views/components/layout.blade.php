<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Aulab Post</title>
    {{-- La direttiva @vite carica i file CSS e JS compilati (inclusi Bootstrap) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    {{-- Richiama il componente navbar --}}
    <x-navbar/> 

    <div class="min-vh-100">
        {{ $slot }} {{-- Il contenuto specifico di ogni pagina andrà qui --}}
    </div>

    {{-- Richiama il componente footer --}}
    <x-footer/>

</body>
</html>
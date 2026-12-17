<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="id-edge">
    <title>Idea </title>
    <meta link="icon" href="/build/logo.png">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-background text-foreground">
    <x-layout.nav />
<main class="w-full max-w-7xl mx-auto py-15 px-4 min-h-screen">
    {{ $slot }}
</main>
</body>

</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>

<header>
    <nav>
        <ul class="flex">
            <x-link href="/">Home</x-link>
            <x-link href="/about">About</x-link>
            <x-link href="/jobs">Jobs</x-link>
        </ul>
    </nav>
</header>

    {{ $slot }}

</body>
</html>
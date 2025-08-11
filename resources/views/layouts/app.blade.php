<!doctype html>
<html lang="hu">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'Foglalás' }}</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
  @livewireStyles
</head>
<body class="bg-gray-50 text-gray-900">
  <div class="max-w-6xl mx-auto p-4">
    <header class="flex items-center justify-between py-4">
      <a href="/" class="text-xl font-semibold">Vendégház</a>
      <nav class="flex gap-4 text-sm">
        <a class="hover:underline" href="/">Foglalás</a>
        <a class="hover:underline" href="/admin/bookings">Admin</a>
      </nav>
    </header>
    <main class="py-4">
      {{ $slot ?? '' }}
      @yield('content')
    </main>
  </div>
  @livewireScripts
</body>
</html>

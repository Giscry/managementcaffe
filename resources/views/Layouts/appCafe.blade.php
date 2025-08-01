<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet" />
</head>

<body class="bg-gray-100 font sans">
  <div class="flex">
    @include('components.sidebar')
    <!--Main Content -->
    <main class="flex-1 p-8">
      @yield('main')
    </main>
  </div>
  @stack('scripts')
</body>
</html>
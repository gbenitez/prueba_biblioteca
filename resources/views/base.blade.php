<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('titulo', 'RutaBike')</title>
  <meta name="description" content="@yield('descripcion', 'Encuentra rodadas en bici cerca de ti y organiza las de tu club.')">
  <meta name="theme-color" content="#080809">
  @stack('meta')
  @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen @yield('clase-body')">
  <a href="#contenido" class="sr-only focus:not-sr-only focus:absolute focus:top-2 focus:left-2 focus:z-50 focus:rounded-lg focus:bg-superficie focus:px-4 focus:py-2">Saltar al contenido</a>
  @yield('cuerpo')
</body>
</html>
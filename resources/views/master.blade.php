<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>tienda</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body>
    <!-- Aquí va el contenido visible -->
     ç@include('secciones.menu')
     <div> class="container">

        @yield('contenido')
     </div>
     @include('secciones.footer')
</body>
</html>
<!-- unico file con html -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'DB_MYSQL_COLEGATO' }}</title>



    <!-- link bts -->



    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <!-- SCRPT IKON -->
    <script src="https://kit.fontawesome.com/daf6ff33d9.js" crossorigin="anonymous"></script>
    <!-- <link rel="stylesheet" href="style.css"> -->


    <!-- css -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>



<!-- navbar -->

<x-navbar />
<!-- fine navbar -->



<body class="d-flex flex-column min-vh-100">


    <main class="flex-grow-1">

        {{$slot}}



    </main>

    <x-footer />
















    <!-- scr bts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

   
</body>

</html>
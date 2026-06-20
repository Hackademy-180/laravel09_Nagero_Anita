<x-layout>



    <!-- navbar -->

    <x-navbar />
    <!-- fine navbar -->

    <div class="d-flex justify-content-center align-items-center">
        <div class="text-center">


            <h1 class="display-3 text-center fw-bold">Benvenuto nel Blog</h1>


            <p class="text-center fs-4">Scopri tutti gli articoli o aggiungine uno nuovo</p>


            <div class="d-flex gap-3 justify-content-center mt-4 btn-costum">
                <a href="{{ route('articoli') }}" class="btn btn-light btn-lg btn-costum">Vedi Articoli</a>
                <a href="{{ route('articoli.crea') }}" class="btn btn-info btn-lg btn-costum">+ Aggiungi</a>
            </div>
        </div>
    </div>



    <!-- fine pagina -->
</x-layout>
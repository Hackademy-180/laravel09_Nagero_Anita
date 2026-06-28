<x-layout>




    <div class="d-flex justify-content-center align-items-center">
        <div class="text-center">


            <h1 class="display-3 text-center fw-bold">Benvenuto nel Blog</h1>


            <p class="text-center fs-4">Scopri tutti gli articoli o aggiungine uno nuovo</p>


            <div class="d-flex gap-3 justify-content-center mt-4 btn-costum">
                <a href="{{ route('articles') }}" class="btn btn-light btn-costum">Vedi Articoli</a>
                <a href="{{ route('articles.create') }}" class="btn btn-info btn-costum">+ Aggiungi</a>
            </div>
        </div>
    </div>



    <!-- fine pagina -->
</x-layout>
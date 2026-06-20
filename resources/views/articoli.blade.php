<x-layout>
    <!-- navbar -->

    <x-navbar />
    <!-- fine navbar -->
    <div class="container py-5">
        <h2 class="mb-4">Tutti gli Articoli</h2>

        @forelse ($articoli as $articolo)
        <div class="card mb-3">
            <div class="card-body">
                <h5 class="card-title fw-bold text-center">{{ $articolo->nome }}</h5>
                <p class="card-text text-center ">{{ $articolo->descrizione }}</p>
                <span class="badge bg-info">€ {{ $articolo->prezzo }}</span>
            </div>
        </div>
        @empty
        <p>Nessun articolo ancora. <a href="{{ route('articoli.crea') }}">Aggiungine uno!</a></p>
        @endforelse
    </div>

 


    <!-- fine pagina -->
</x-layout>
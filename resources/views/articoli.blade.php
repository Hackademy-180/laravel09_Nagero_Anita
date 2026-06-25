<x-layout>
    <!-- navbar -->

    <x-navbar />
    <!-- fine navbar -->
    <div class="container py-5">
        <h2 class="mb-4">Tutti gli Articoli</h2>

        <div class="row g-3">

            @forelse ($articoli as $articolo)
            <div class="col-12 col-md-4">
                <div class="card h-100">
                    <div class="card-body">

                        @if ($articolo->immagine)
                        <img src="{{ asset('storage/' . $articolo->immagine) }}"
                            class="img-fluid mb-2 w-100"
                            style="max-height: 180px; object-fit: cover; border-radius: 4px;">
                        @endif

                        <h5 class="card-title fw-bold text-center">{{ $articolo->nome }}</h5>
                        <p class="card-text text-center">{{ $articolo->descrizione }}</p>
                        <span class="badge bg-info">€ {{ $articolo->prezzo }}</span>

                    </div>
                </div>
            </div>
            @empty
            <p>Nessun articolo ancora. <a href="{{ route('articoli.crea') }}">Aggiungine uno!</a></p>
            @endforelse

        </div>
    </div>

</x-layout>
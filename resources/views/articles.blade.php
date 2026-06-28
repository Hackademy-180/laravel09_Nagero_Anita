<x-layout>
   
    <!-- fine navbar -->
    <div class="container py-5">
        <h2 class="mb-4">Tutti gli Articoli</h2>

            @if (session('success'))
                <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

            <div class="row g-3">

                @forelse ($articles as $article)
          
            <div class="col-12 col-md-4">
                <div class="card h-100">
                    <div class="card-body">

                      @if ($article->image)
                        
                      <img src="{{ asset('storage/' . $article->image) }}" class="img-fluid mb-2 w-100" style="max-height: 180px; object-fit: contain; border-radius: 4px;">
                 
                      @endif

                        <h5 class="card-title fw-bold text-center">{{ $article->name }}</h5>
                        <p class="card-text text-center">{{ $article->description }}</p>
                        <span class="badge bg-info">€ {{ $article->price }}</span>

                    </div>
                </div>
            </div>
            @empty
            <p>Nessun articolo ancora. </p>
            @endforelse

        </div>
    </div>

</x-layout>
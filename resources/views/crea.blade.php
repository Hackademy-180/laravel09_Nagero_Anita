<x-layout>
    <!-- navbar -->

    <x-navbar />
    <!-- fine navbar -->
    <div class="container py-5">
        <div class="row mt-4 justify-content-center">
            <div class="col-12 col-md-6 justify-content-center">
                <h2 class="text-center fw-bold fs-4 mb-4">Aggiungi Articolo</h2>

                <form class="rounded-4 shadow bg-success p-3" action="{{ route('articoli.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nome prodotto</label>
                        <input name="nome" type="text" class="form-control" id="name">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Descrizione</label>
                        <textarea name="descrizione" class="form-control" id="description" rows="10"></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="prezzo" class="form-label">Prezzo (€)</label>


                        <div class="d-flex">

                            <input name="prezzo" type="text" class="form-control d-flex me-3" id="prezzo">
                        </div>
                        <div class="mb-4">
                            <label for="immagine" class="form-label">URL Immagine</label>
                            <input name="immagine" id="immagine" type="text" class="form-control" placeholder="https://...">
                        </div>
                    </div>
                    <button type="submit" class="btn btn-info">Aggiungi</button>
                </form>

            </div>
        </div>
    </div>








    <!-- fine pagina -->
</x-layout>
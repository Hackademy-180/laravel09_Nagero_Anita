<x-layout>
    <div class="container py-5">
        <div class="row mt-4 justify-content-center">
            <div class="col-12 col-md-6 justify-content-center">
                <h2 class="text-center fw-bold fs-4 mb-4">Add Article</h2>

                <form class="rounded-4 shadow bg-success p-3" action="{{ route('articles.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label text-white">Name</label>
                        <input name="name" type="text" class="form-control @error('name') is-invalid @enderror"
                            id="name" value="{{ old('name') }}">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label text-white">Description</label>
                        <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                            id="description" rows="5">{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label text-white">Price (€)</label>
                        <input name="price" type="text" class="form-control @error('price') is-invalid @enderror"
                            id="price" value="{{ old('price') }}">
                        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="image" class="form-label text-white">Image</label>
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror">
                        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-info w-100 fw-bold">Add Article</button>
                </form>
            </div>
        </div>
    </div>
</x-layout>
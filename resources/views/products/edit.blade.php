@extends('layouts.app1')

@section('content')
<main class="content">
    <div class="container-fluid p-0">

        <h1 class="h3 mb-3"><strong>Edit Product</strong></h1>

        <div class="row">
            <div class="col-12 col-lg-12 col-xxl-12 d-flex">
                <div class="card flex-fill">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Update Product</h5>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('products.update', $product->id) }}">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label class="form-label" for="name">Product Name</label>
                                <input type="text" name="name" value="{{ old('name', $product->name) }}"
                                    class="form-control" id="name" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="price">Price</label>
                                <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}"
                                    class="form-control" id="price" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label" for="discription">Discription</label>
                                <textarea name="discription" class="form-control" id="discription" rows="3">{{ old('discription', $product->discription) }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary">Update</button>
                        </form>
                    </div>

                </div>
            </div>
        </div>

    </div>
</main>
@endsection

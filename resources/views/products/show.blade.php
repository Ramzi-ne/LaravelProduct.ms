@extends('layouts.app1')

@section('content')
<main class="content">
    <div class="container-fluid p-0">

        <h1 class="h3 mb-3"><strong>Product Details</strong></h1>

        <div class="row">
            <div class="col-12 col-lg-12 col-xxl-12 d-flex">
                <div class="card flex-fill">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Details of Product #{{ $product->id }}</h5>
                        <a href="{{ route('products.index') }}" class="btn btn-secondary">Back</a>
                    </div>

                    <div class="card-body">
                        <p><strong>ID:</strong> {{ $product->id }}</p>
                        <p><strong>Name:</strong> {{ $product->name }}</p>
                        <p><strong>Price:</strong> ${{ $product->price }}</p>
                        <p><strong>Discription:</strong> {{ $product->discription }}</p>

                       
                        <p><strong>Created At:</strong> {{ $product->created_at->format('d/m/Y H:i') }}</p>
                        <p><strong>Updated At:</strong> {{ $product->updated_at->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>
@endsection

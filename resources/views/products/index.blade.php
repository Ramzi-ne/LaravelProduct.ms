@extends('layouts.app1')

@section('content')
    <main class="content">
        <div class="container-fluid p-0">

            <h1 class="h3 mb-3"><strong>Dashboard</strong> </h1>



            <div class="row">
                <div class="col-12 col-lg-12 col-xxl-12 d-flex">
                    <div class="card flex-fill">
                        <div class="card-header">
                            @if (session('success'))
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    {{ session('success') }}
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"
                                        aria-label="Close"></button>
                                </div>
                            @endif


                            <h5 class="card-title mb-0">Latest Projects</h5>
                            <a href="{{ route('products.create') }}" class="btn btn-success">create</a>
                        </div>
                        <table class="table table-hover my-0">
                            <thead>
                                <tr>
                                    <th>id</th>
                                    <th class="d-none d-xl-table-cell">name</th>
                                    <th class="d-none d-xl-table-cell">price</th>
                                    <th class="d-none d-xl-table-cell">discription</th>

                                    <th class="d-none d-md-table-cell" colspan="3">actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $product)
                                    <tr>
                                        <td>{{ $product->id }}</td>
                                        <td class="d-none d-xl-table-cell">{{ $product->name }}</td>
                                        <td class="d-none d-xl-table-cell">${{ $product->price }}</td>
                                        <td><span class="d-none d-xl-table-cel">{{ $product->discription }}</span></td>

                                        <td class="d-none d-md-table-cell">
                                            <a href="{{ route('products.show', $product->id) }}"
                                                class="btn btn-info">Details</a>

                                        </td>
                                        <td class="d-none d-md-table-cell">
                                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">Edit</a>
                                        </td>
                                        <td class="d-none d-md-table-cell">
                                            <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger"
                                                    onclick="return confirm('Are you sure you want to delete this product?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                        </table>
                    </div>
                </div>

            </div>

        </div>

    </main>
@endsection

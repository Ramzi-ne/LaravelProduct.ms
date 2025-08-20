@extends('layouts.app1')

@section('content')
    <main class="content">
        <div class="container-fluid p-0">

            <h1 class="h3 mb-3">Products</h1>

            <div class="row">


                <div class="col-md-12 col-xl-12">
                    <div class="tab-content">
                        <div class="tab-pane fade show active" id="account" role="tabpanel">

                            <div class="card">
                                <div class="card-header">

                                    <h5 class="card-title mb-0">Public info</h5>
                                </div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('products.store') }}">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-8">
                                                <div class="mb-3">
                                                    <label class="form-label" for="name">Product Name</label>
                                                    <input type="text" name="name" class="form-control" id="name"
                                                        placeholder="Product Name" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label" for="price">Price </label>
                                                    <input type="number" step="0.01" name="price" class="form-control"
                                                        id="price" placeholder="Price" required>
                                                </div>

                                                <div class="mb-3">
                                                    <label class="form-label" for="discription">Discription</label>
                                                    <textarea rows="2" name="discription" class="form-control" id="discription"
                                                        placeholder="Tell something about product"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <button type="submit" class="btn btn-primary">Save</button>
                                    </form>


                                </div>
                            </div>



                        </div>

                    </div>
                </div>
            </div>

        </div>
    </main>
@endsection

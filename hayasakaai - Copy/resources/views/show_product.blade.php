@extends('layouts.app')

@section('content')
<section class="py-5">
            <div class="container px-4 px-lg-5 my-5">
                <div class="row gx-4 gx-lg-5 align-items-center">
                <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-around">
                <div class="">
                            <img src="{{ asset('images/'.$product->image) }}" alt="" width="400px">
                        </div>                    <div class="col-md-6">
                        <div class="">
                            <h1>{{ $product->name }}</h1>
                            <h4>Rp : {{ $product->price }}</h4>
                            <p>Stok : {{ $product->stock }}</p>
                            <p class="lead">{{ $product->description }}</p>
                        <div class="d-flex">
                        @if (!Auth::user()->is_admin)
                        <form action="{{ route('add_to_cart', $product) }}" method="post">
                                @csrf
                                <div class="input-group mb-3">
                                    <input type="number" class="form-control" aria-describedby="basic-addon2" name="amount" value=1>
                                    <div class="input-group-append">
                                    <button class="btn btn-outline-dark flex-shrink-0" type="submit">
                                <i class="bi-cart-fill me-1"></i>
                                Add to cart
                            </button>
                                    </div>
                                </div>
                            </form>
                            @else
                            <form action="{{ route('edit_product', $product) }}" method="get">
                                <button type="submit" class="btn btn-primary">Edit product</button>
                            </form>
                            @endif
                        </div>
                    </div>
                    @if ($errors->any())
                    @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                    @endforeach
                    @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

@endsection


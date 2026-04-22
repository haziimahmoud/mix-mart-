@extends('layouts.master')

@section('content')
    <div class="product-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">Featured</span> Products</h3>
                        <p>.</p>
                    </div>
                </div>
            </div>
            <div class="row">

                @foreach (\App\Models\Product::limit(6)->get() as $item)
                    <div class="col-lg-4 col-md-6 text-center">
                        <div class="single-product-item">
                            <div class="product-image">
                                <a href="{{ route('shop.index') }}">
                                    <img src="{{ asset('assets/img/' . $item->imagepath) }}"
                                    style="max-height: 250px;min-height: 250px; object-fit: contain;"
                                        alt="{{ $item->name }}">
                                    </a>
                            </div>
                            <h3>{{ $item -> name }}</h3>
                            <h3>{{ $item -> description }}</h3>
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>
@endsection

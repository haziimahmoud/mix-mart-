@extends('layouts.master')

@section('content')
	<!-- breadcrumb-section -->
	<div class="breadcrumb-section breadcrumb-bg">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="breadcrumb-text">
						<p></p>
						<h1>Cart</h1>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end breadcrumb section -->

	<!-- cart -->
	<div class="cart-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 col-md-12">
					<div class="cart-table-wrap">
						<table class="cart-table">
							<thead class="cart-table-head">
								<tr class="table-head-row">
									<th class="product-remove"></th>
									<th class="product-image">Product Image</th>
									<th class="product-name">Name</th>
									<th class="product-price">Price</th>
									<th class="product-quantity">Quantity</th>
									<th class="product-total">Total</th>
								</tr>
							</thead>
							<tbody>
                                @php $total = 0 @endphp
                                @if(session('cart'))
                                    @foreach(session('cart') as $id => $details)
                                        @php $total += $details['price'] * $details['quantity'] @endphp
                                        <tr class="table-body-row">
                                            <td class="product-remove"><a href="{{ route('cart.remove', $id) }}"><i class="far fa-window-close"></i></a></td>
                                            <td class="product-image"><img src="{{ asset('assets/img/' . $details['imagepath']) }}" alt=""></td>
                                            <td class="product-name">{{ $details['name'] }}</td>
                                            <td class="product-price">${{ $details['price'] }}</td>
                                            <td class="product-quantity"><input type="number" value="{{ $details['quantity'] }}" readonly></td>
                                            <td class="product-total">${{ $details['price'] * $details['quantity'] }}</td>
                                        </tr>
                                    @endforeach
                                @else
                                    <tr class="table-body-row">
                                        <td colspan="6" class="text-center">Your cart is empty!</td>
                                    </tr>
                                @endif
							</tbody>
						</table>
					</div>
				</div>

				<div class="col-lg-4">
					<div class="total-section">
						<table class="total-table">
							<thead class="total-table-head">
								<tr class="table-total-row">
									<th>Total</th>
									<th>Price</th>
								</tr>
							</thead>
							<tbody>
								<tr class="total-data">
									<td><strong>Subtotal: </strong></td>
									<td>${{ $total }}</td>
								</tr>
								<tr class="total-data">
									<td><strong>Shipping: </strong></td>
									<td>$45</td>
								</tr>
								<tr class="total-data">
									<td><strong>Total: </strong></td>
									<td>${{ $total + ($total > 0 ? 45 : 0) }}</td>
								</tr>
							</tbody>
						</table>
						<div class="cart-buttons">
							<a href="{{ route('home') }}" class="boxed-btn">Update Cart</a>
							<a href="{{ route('checkout.index') }}" class="boxed-btn black">Check Out</a>
						</div>
					</div>

					<div class="coupon-section">
						<h3>Apply Coupon</h3>
						<div class="coupon-form-wrap">
							<form action="index.html">
								<p><input type="text" placeholder="Coupon"></p>
								<p><input type="submit" value="Apply"></p>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- end cart -->
@endsection

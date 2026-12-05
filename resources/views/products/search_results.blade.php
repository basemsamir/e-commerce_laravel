@extends('layouts.master')

@section('breadcrumb')
<div class="products-breadcrumb">
		<div class="container">
			<ul>
				<li><i class="fa fa-home" aria-hidden="true"></i><a href="{{ route('home') }}">Home</a><span>|</span></li>
				<li>Search Results</li>
			</ul>
		</div>
</div>
@stop

@section('content')
<div class="w3l_banner_nav_right_banner3">
	<h3>Best Deals For New Products<span class="blink_me"></span></h3>
</div>
<div class="clearfix"> </div>
<div class="w3ls_w3l_banner_nav_right_grid w3ls_w3l_banner_nav_right_grid_sub">
	<h3>Search Results</h3>
	<div class="w3ls_w3l_banner_nav_right_grid1">

		@foreach($products as $product)
			@include('products.card')
		@endforeach
		<div class="clearfix"> </div>
	</div>
</div>
@stop

@section('javascript')
@include('products.cart-script')
@stop

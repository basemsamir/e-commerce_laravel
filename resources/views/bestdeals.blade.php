@extends('layouts.master')

@section('breadcrumb')
<div class="products-breadcrumb">
		<div class="container">
			<ul>
				<li><i class="fa fa-home" aria-hidden="true"></i><a href="{{ route('home') }}">Home</a><span>|</span></li>
				<li>Best Deals</li>
			</ul>
		</div>
</div>
@stop

@section('content')
<div class="w3l_banner_nav_right_banner3">
	<h3>Best Deals For New Products<span class="blink_me"></span></h3>
</div>
<div class="w3l_banner_nav_right_banner3_btm">
	<div class="col-md-4 w3l_banner_nav_right_banner3_btml">
		<div class="view view-tenth">
			<img src="images/13.jpg" alt=" " class="img-responsive">
			<div class="mask">
				<h4>Grocery Store</h4>
				<p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt.</p>
			</div>
		</div>
		<h4>Utensils</h4>
		<ol>
			<li>sunt in culpa qui officia</li>
			<li>commodo consequat</li>
			<li>sed do eiusmod tempor incididunt</li>
		</ol>
	</div>
	<div class="col-md-4 w3l_banner_nav_right_banner3_btml">
		<div class="view view-tenth">
			<img src="images/14.jpg" alt=" " class="img-responsive">
			<div class="mask">
				<h4>Grocery Store</h4>
				<p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt.</p>
			</div>
		</div>
		<h4>Hair Care</h4>
		<ol>
			<li>enim ipsam voluptatem officia</li>
			<li>tempora incidunt ut labore et</li>
			<li>vel eum iure reprehenderit</li>
		</ol>
	</div>
	<div class="col-md-4 w3l_banner_nav_right_banner3_btml">
		<div class="view view-tenth">
			<img src="images/15.jpg" alt=" " class="img-responsive">
			<div class="mask">
				<h4>Grocery Store</h4>
				<p>Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt.</p>
			</div>
		</div>
		<h4>Cookies</h4>
		<ol>
			<li>dolorem eum fugiat voluptas</li>
			<li>ut aliquid ex ea commodi</li>
			<li>magnam aliquam quaerat</li>
		</ol>
	</div>
	<div class="clearfix"> </div>
</div>
<div class="w3ls_w3l_banner_nav_right_grid">
		<h3>Popular Brands</h3>
		@foreach($category_products as $category)
			<div class="w3ls_w3l_banner_nav_right_grid1">
			<h6>{{$category->name}}</h6>
			@foreach($category->products as $product)
				@include('products.card')
			@endforeach
			<div class="clearfix"> </div>
		</div>

		@endforeach
</div>
@stop

@section('javascript')
@include('products.cart-script')
@stop

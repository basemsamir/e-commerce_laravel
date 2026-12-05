@extends('layouts.master')

@section('breadcrumb')
<div class="products-breadcrumb">
		<div class="container">
			<ul>
				<li><i class="fa fa-home" aria-hidden="true"></i><a href="{{ route('home') }}">Home</a><span>|</span></li>
				@if($category->parentcategory)
					<li>{{$category->parentcategory->name}}</li>
				@else
					<li>{{$category->name}}</li>
				@endif
			</ul>
		</div>
</div>
@stop

@section('content')
<div class="{{ $category->image_class_css }}">
	<h3>Best Deals For New Products<span class="blink_me"></span></h3>
</div>
<div class="clearfix"> </div>
<div class="w3ls_w3l_banner_nav_right_grid w3ls_w3l_banner_nav_right_grid_sub">
	<h3>{{$category->name}} Products</h3>
	<div class="w3ls_w3l_banner_nav_right_grid1">

		@foreach($category->products as $product)
			@include('products.card')
		@endforeach
		<div class="clearfix"> </div>
	</div>
</div>
@stop
@section('javascript')
@include('products.cart-script')
@stop

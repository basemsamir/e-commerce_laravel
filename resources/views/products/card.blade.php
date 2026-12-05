{{-- Product card used in product grids. Expects $product. --}}
<div class="col-md-3 w3ls_w3l_banner_left">
	<div class="hover14 column">
	<div class="agile_top_brand_left_grid w3l_agile_top_brand_left_grid">
		<div class="agile_top_brand_left_grid_pos">
			<img src="{{ asset('images/offer.png') }}" alt=" " class="img-responsive">
		</div>
		<div class="agile_top_brand_left_grid1">
			<figure>
				<div class="snipcart-item block">
					<div class="snipcart-thumb">
						<a href="{{ route('product.show', $product->id) }}"><img src="{{ asset('images/'.$product->image) }}" alt=" " class="img-responsive"></a>
						<p>{{ $product->title }}</p>
						<h4>${{ $product->discount_price }} <span>${{ $product->original_price }}</span></h4>
					</div>
					<div class="snipcart-details">
						@include('products.form')
					</div>
				</div>
			</figure>
		</div>
	</div>
	</div>
</div>

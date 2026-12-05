{{-- "Add to cart" form. Expects $product. Needs @include('products.cart-script') on the page. --}}
<form method="post" onsubmit="sendItemData(event);">
  <fieldset>
    @auth
      <input type="hidden" name="user_token" value="{{ Auth::user()->api_token }}">
    @endauth
    <input type="hidden" name="item_id" value="{{ $product->id }}" />
    <input type="submit" name="submit" value="Add to cart" class="button" />
  </fieldset>
</form>

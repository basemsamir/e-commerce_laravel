{{-- Sends the "Add to cart" forms (products.form) to the cart API. --}}
<script>
function sendItemData(event){
  event.preventDefault();
  $.ajax({
    url: '{{ route("api.cart.add") }}',
    type: 'POST',
    data: $(event.target).serialize(),
    success:function(response){
      alert(response.message);
    },
    error:function(error){
      alert(error.responseJSON ? (error.responseJSON.message || error.responseJSON.error) : 'Something went wrong, please try again.');
      console.log(error);
    }
  });
}
</script>

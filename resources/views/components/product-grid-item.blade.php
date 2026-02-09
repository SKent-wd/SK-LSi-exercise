<a href="{{ route('product.show', $product) }}">
    <img class="productIcon animate__animated animate__pulse" src="{{ asset('images/product/' . $product->image) }}" alt="{{ $product->name }}">
    {{ $product->name }}
</a>
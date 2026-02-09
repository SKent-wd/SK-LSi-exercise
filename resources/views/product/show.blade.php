<x-layout>
    <h1>{{ $product->name }}</h1>

    <div class="product-page">
        <div>
            <img src="{{ asset('images/product/' . $product->image) }}" alt="{{ $product->name }}">
        </div>

        <div>
            {!! $product->description !!}

            <p>&pound;{{ $product->price }}</p>
        </div>
        
        <div>
            <img class="productIcon" src="{{ asset('images/product/' . $product->image2) }}" alt="{{ $product->name }}">
            <p>&pound;{{ $product->price }}</p>
        </div>

        <div>
            <img class="productIcon" src="{{ asset('images/product/' . $product->image3) }}" alt="{{ $product->name }}">
            <p>&pound;{{ $product->price }}</p>
        </div>

        <div>
            <h3>Enquire about this product</h3>
            <form method="POST" action="{{ '/product/emailPreview' }}" class="productEnquiry">
                @csrf
                <input type="hidden" id="productname" name="productname" value="{{ $product->name }}" required>
                <label for="username">Your name:</label> <span class="required">*</span><br />
                <input type="text" id="username" name="username" class="@error('username') is-invalid @enderror" required><br />
                @error('username')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                <label for="organisation">Organisation:</label> <span class="required">*</span><br />
                <input type="text" id="organisation" name="organisation" class="@error('organisation') is-invalid @enderror" required><br />
                @error('organisation')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                <label for="phonenumber">Phone number:</label> <span class="required">*</span><br />
                <input type="text" id="phonenumber" name="phonenumber" class="@error('phonenumber') is-invalid @enderror" required><br />
                @error('phonenumber')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                <label for="email">Email:</label> <span class="required">*</span><br />
                <input type="text" id="email" name="email" class="@error('email') is-invalid @enderror" required><br />
                @error('email')
                    <div class="alert alert-danger">{{ $message }}</div>
                @enderror
                <label for="address">Address:</label><br />
                <textarea id="address" name="address"></textarea><br />
                <button type="submit">Send enquiry</button>
            </form>
            <p><span class="required">*</span>Required field</p>
        </div>
    </div>
</x-layout>
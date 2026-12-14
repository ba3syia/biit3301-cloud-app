<h1>Edit Product</h1>

<form action="{{ route('products.update', $product->id) }}" method="POST">

    @csrf
    @method('PUT')

    <input type="text" name="prod_name"
        value="{{ $product->prod_name }}">

    <br><br>

    <input type="text" name="prod_price"
        value="{{ $product->prod_price }}">

    <br><br>

    <input type="text" name="prod_category"
        value="{{ $product->prod_category }}">

    <br><br>

    <button type="submit">
        Update
    </button>

</form>
<h1>Product Inventory</h1>

@if(session('success'))

    <div style="color:green;">
        {{ session('success') }}
    </div>

@endif

<form action="{{ route('products.index') }}" method="GET">

    <input type  ="text" name="search" placeholder="Search Product">

    <button type="submit">Search</button>

</form>

<br>

<a href="{{ route('products.create') }}">Add Product</a>

<br><br>

<table border="1">

    <tr>
        <th>Product Name</th>
        <th>Product ID</th>
        <th>Price</th>
        <th>Category</th>
        <th>Actions</th>
    </tr>

    @foreach($products as $p)

    <tr>

        <td>{{ $p->prod_name }}</td>
        <td>{{ $p->prod_id }}</td>
        <td>{{ $p->prod_price }}</td>
        <td>{{ $p->prod_category }}</td>

        <td>

            <a href="{{ route('products.edit', $p->id) }}">
                Edit
            </a>

            <form action="{{ route('products.destroy', $p->id) }}" method="POST">

                @csrf
                @method('DELETE')

                <button type="submit">
                    Delete
                </button>

            </form>

        </td>

    </tr>

    @endforeach

</table> 
<h1>Product Registration</h1>

@if ($errors->any())

    <div 
    
    style = " color:red;">

        <ul>
            @foreach ($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach
        </ul>

    </div>

@endif

<form action="{{ route('products.store') }}" method="POST">

    @csrf

    <div>
        <label> Product Name </label><br>
        <input type ="text" name="prod_name">
    </div>

    <br>

    <div>
        <label> Product ID </label><br>
        <input type="text" name="prod_id">
    </div>

    <br>

    <div>
        <label> Product Price </label><br>
        <input type="text" name="prod_price">
    </div>

    <br>

    <div>
        <label>Product Category</label><br>
        <input type = "text" name="prod_category">
    </div>

    <br>

    <button type="submit"> Register Product </button>

</form>
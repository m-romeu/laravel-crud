@extends('app')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-2"><a href="{{ url('products/create') }}" class="btn btn-primary">New product</a></div>
        <div class="col-2"> <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#products-modal">
        New product (modal)
        </button></div>
        <div class="col-10"></div>
    </div>

    <div class="row">
        <table class="table table-light">

            <thead class="thead-light">
                <tr>
                    <th>Name</th>
                    <th>Quantity</th>
                    <th>Buying Price</th>
                    <th>Selling Price</th>
                    <th>Description</th>            
                    <th>Weight</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <!-- <td><img class="img-thumbnail img-fluid" src="{{ asset('storage').'/'.$product->Foto }}" width="120" alt=""></td>-->
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->quantity }}</td>
                    <td>{{ $product->buyingPrice }}</td>
                    <td>{{ $product->sellingPrice }}</td>
                    <td>{{ $product->description }}</td>
                    <td>{{ $product->weight }}</td>
                    <td>{{ $product->image }}</td>
                    <td> 
                        <a href="{{ url('/products/'.$product->id.'/edit') }}" class="btn btn-warning">Edit</a>
                        |
                        <form action="{{ url('/products/'.$product->id) }}" method="post" class="d-inline">
                            @csrf
                            {{ method_field('DELETE') }}
                            <input type="submit" onclick="return confirm('¿Delete?')" value="Delete" class="btn btn-danger">
                        </form>                
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>     
        {{ $products->links() }}
    </div>

    <div class="modal fade" id="products-modal" tabindex="-1" role="dialog" aria-labelledby="productsModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
            <div class="modal-body">
                <form id="form-save-modal" action="{{ url('/products') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @include('product_form', ['modo' => 'Create'])
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" id="close-modal" data-bs-dismiss="modal" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
            </div>
        </div>
    </div>

</div>
<script>
    $(document).ready(function () {
    $('#form-save-modal').on('submit', function (e) {
        e.preventDefault();

        $.ajax({
            type: 'POST',
            url: '/products/savemodal',
            data: $(this).serialize(),
            success: function (response) {
                alert(response);
                window.location.href = '/products';
            },
            error: function (xhr, status, error) {
                alert('Ocurrió un error al guardar el producto.');
            }
        });
    });
});
</script>    
@endsection
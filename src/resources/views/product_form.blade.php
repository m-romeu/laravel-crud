<h1>{{ $modo }} product</h1>
@if(count($errors) > 0)
    <div class="alert alert-danger" role="alert">
        <ul>
        @foreach($errors->all() as $error) 
            <li>{{ $error }}</li>
        @endforeach
        </ul>
    </div>    
@endif

<div class="form-group">
    <div>
        <label for="name">Name</label>
        <input class="form-control" type="text" name="name" value="{{ isset($product->name) ? $product->name : '' }}" id="name">
    </div>
</div>

<div class="form-group">
    <label for="quantity">Quantity</label>
    <input class="form-control" type="text" name="quantity" value="{{ isset($product->quantity) ? $product->quantity :  '' }}" id="quantity">
</div>

<div class="form-group">
    <label for="buyingPrice">buyingPrice</label>
    <input class="form-control" type="text" name="buyingPrice" value="{{ isset($product->buyingPrice) ? $product->buyingPrice :  '' }}" id="buyingPrice">
</div>

<div class="form-group">
    <label for="sellingPrice">sellingPrice</label>
    <input class="form-control" type="text" name="sellingPrice" value="{{ isset($product->sellingPrice) ? $product->sellingPrice :  '' }}" id="sellingPrice">
</div>

<div class="form-group">
    <label for="weight">weight</label>
    <input class="form-control" type="text" name="weight" value="{{ isset($product->weight) ? $product->weight :  '' }}" id="weight">
</div>

<div class="form-group">
    <label for="description">description</label>
    <input class="form-control" type="text" name="description" value="{{ isset($product->description) ? $product->description :  '' }}" id="description">
</div>

<div class="form-group">
    <label for="Foto">Foto</label>
    <br>
    @if(isset($product->image_url))
    <img class="img-thumbnail img-fluid" src="{{ asset('storage').'/'.$product->image_url }}" width="120" alt="">
    @endif
    <input class="form-control" type="file" name="image_url" id="image_url">
</div>

<div class="form-group">
    <input class="btn btn-success" type="submit" value="{{ $modo }} product"> | <a class="btn btn-primary" href="{{ url('products') }}">Back</a>
</div>
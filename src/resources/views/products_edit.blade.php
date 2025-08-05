@extends('app')
@section('content')
<div class="container">

    <form action="{{ url('/products/'.$product->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        {{ method_field('PATCH') }}
        @include('product_form', ['modo' => 'Edit'])
    </form>

</div>
@endsection
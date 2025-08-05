@extends('app')
@section('content')
<div class="container">

    <form action="{{ url('/products') }}" method="post" enctype="multipart/form-data">
        @csrf
        @include('product_form', ['modo' => 'Create'])
    </form>

</div>
@endsection
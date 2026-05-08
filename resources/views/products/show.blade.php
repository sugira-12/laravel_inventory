@extends('layouts.app')
@section('content')
 <h1>{{ $product->name }}</h1>
 <table>
 <tr><th>ID</th><td>{{ $product->id }}</td></tr>
 <tr><th>Name</th><td>{{ $product->name }}</td></tr>
 <tr><th>Price</th><td>${{ $product->price }}</td></tr>
 <tr><th>Quantity</th><td>{{ $product->quantity }}</td></tr>
 <tr><th>Min Stock</th><td>{{ $product->minValueStock }}</td></tr>
 </table>
 <br>
 <a href="{{ route('products.edit', $product->id) }}"
 class="btn btn-green">Edit</a>
 <a href="{{ route('products.index') }}"
 class="btn btn-green">Back</a>
@endsection
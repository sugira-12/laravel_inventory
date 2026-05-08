@extends('layouts.app')
@section('content')
 <h1>All Products</h1>
 <table>
 <thead>
 <tr>
 <th>ID</th><th>Name</th><th>Price</th>
 <th>Quantity</th><th>Min Stock</th><th>Actions</th>
 </tr>
 </thead>
 <tbody>
 @foreach($products as $product)
 <tr>
 <td>{{ $product->id }}</td>
 <td>{{ $product->name }}</td>
 <td>${{ $product->price }}</td>
 <td>{{ $product->quantity }}</td>
 <td>{{ $product->minValueStock }}</td>
 <td>
 <a href="{{ route('products.show', $product->id) }}"
    class="btn btn-green">View</a>
 <a href="{{ route('products.edit', $product->id) }}"
 class="btn btn-green">Edit</a>
 <form action="{{ route('products.destroy', $product->id) }}"
 method="POST" style="display:inline">
 @csrf
 @method('DELETE')
 <button type="submit" class="btn btn-red">Delete</button>
 </form>
 </td>
 </tr>
 @endforeach
 </tbody>
 </table>
@endsection
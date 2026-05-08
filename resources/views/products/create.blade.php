@extends('layouts.app')
@section('content')
 <h1>Add New Product</h1>
 @if($errors->any())
 <div style="color:red; margin-bottom:15px;">
 @foreach($errors->all() as $error)
 <p>{{ $error }}</p>
 @endforeach
 </div>
 @endif
 <form action="{{ route('products.store') }}" method="POST">
 @csrf
 <table>
 <tr>
 <th>Name</th>
 <td><input type="text" name="name"
 value="{{ old('name') }}"></td>
 </tr>
 <tr>
 <th>Price</th>
 <td><input type="number" step="0.01" name="price"
 value="{{ old('price') }}"></td>
 </tr>
 <tr>
 <th>Quantity</th>
 <td><input type="number" name="quantity"
 value="{{ old('quantity') }}"></td>
 </tr>
 <tr>
 <th>Min Stock</th>
 <td><input type="number" name="minValueStock"
 value="{{ old('minValueStock') }}"></td>
 </tr>
 <tr>
 <td colspan="2">
 <button type="submit" class="btn btn-green">Save</button>
 <a href="{{ route('products.index') }}" class="btn">Cancel</a>
 </td>
 </tr>
 </table>
 </form>
@endsection
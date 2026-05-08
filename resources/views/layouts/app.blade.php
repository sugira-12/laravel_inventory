<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
 <title>Inventory App</title>
 <style>
 body { font-family: Arial, sans-serif; margin:0; padding:20px; }
 nav { background:#0D3B26; padding:15px; margin-bottom:20px; }
 nav a { color:white; text-decoration:none; margin-right:20px; }
 table { width:100%; border-collapse:collapse; }
 th,td { padding:10px; border:1px solid #ddd; text-align:left; }
 th { background:#0D3B26; color:white; }
 .btn { padding:8px 15px; text-decoration:none;
 border-radius:4px; border:none; cursor:pointer; }
 .btn-green { background:#1A7A4A; color:white; }
 .btn-red { background:#dc3545; color:white; }
 </style>
</head>
<body>
 <nav>
 <a href="{{ route('products.index') }}">All Products</a>
 <a href="{{ route('products.create') }}">Add Product</a>
 </nav>
 <div>
 @yield('content')
 </div>
</body>
</html>
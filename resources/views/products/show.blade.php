<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Detail Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body style="background: lightgray">
    <div style="row">
        <div>
            <div class="col-md-12 mt-5">
                <div class="card border-0 shadow-sm rounded">
                    <div class="card-body">
                        <h3 class="text-center mb-4">DETAIL PRODUK</h3>
                        <div class="text-center">
                            @if(!empty($product->image))
                                <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->title }}" class="img-fluid" style="max-width: 300px;">
                            @else
                                <img src="https://via.placeholder.com/300x200?text=No+Image" alt="No image" class="img-fluid" style="max-width: 300px;">
                            @endif
                        </div>
                        <hr>
                        <h5>NAMA PRODUK</h5>
                        <p>{{ $product->title }}</p>
                        <h5>DESKRIPSI PRODUK</h5>
                        <div class="product-description">{{ strip_tags($product->description) }}</div>
                        <h5>HARGA PRODUK</h5>
                        <p>{{ "Rp.".number_format ($product->price, 2,',','.') }}</p>
                        <h5>STOK PRODUK</h5>
                        <p>{{ $product->stock }}</p>
                        <a href="{{ route('products.index') }}" class="btn btn-md btn-primary mt-3">KEMBALI</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</body>
</html>
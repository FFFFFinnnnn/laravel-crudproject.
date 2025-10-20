<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Apps Laravel 12</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body style="background: lightgrey;">
    <div class="container mt-5">
        <div class="row">
            <div class=col-md12>
                <h3 class="text-center my-4">APPS LARAVEL 12</h3>
                <h5 class="text-center">By. Samsul Alfin Khoir</h5>
                <hr>
            </div>
            <div class="card border-0 shadow-sm rounded">
                <div class="card-body">
                    <a href="{{ route('products.create') }}" class="btn btn-md btn-success mb-3">TAMBAH PRODUK</a>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th scope="col">GAMBAR</th>
                                <th scope="col">JUDUL</th>
                                <th scope="col">DESKRIPSI</th>
                                <th scope="col">HARGA</th>
                                <th scope="col">STOK</th>
                                <th scope="col" style="width:20%">AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                            <tr>
                                <td>
                                    @php
                                        $img = $product->image;
                                        if (filter_var($img, FILTER_VALIDATE_URL)) {
                                            $src = $img;
                                        } elseif (Str::startsWith($img, ['images/', 'storage/'])) {
                                            $src = asset($img);
                                        } elseif (!empty($img)) {
                                            $src = asset('images/' . $img);
                                        } else {
                                            $src = 'https://via.placeholder.com/150x100?text=No+Image';
                                        }
                                    @endphp
                                    <img src="{{ $src }}" alt="{{ $product->title }}" style="width: 150px;">
                                </td>
                                <td>{{ $product->title }}</td>
                                <td>{{ $product->description }}</td>
                                <td>{{ "Rp.".number_format ($product->price, 2,',','.') }}</td>
                                <td>{{ $product->stock }}</td>
                                <td class="text-center">
                                    <form onsubmit="return confirm('Apakah anda yakin?');" action="{{ route('products.destroy', $product->id) }}" method="POST">
                                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-sm btn-dark">TAMPIL</a>
                                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-primary">UBAH</a>
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">HAPUS</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <div class="alert alert-danger">
                                Data produk belum tersedia.
                            </div>
                            @endforelse
                        </tbody>
                    </table>
                    {{ $products->links() }}
                    </div>
                </div> 
            </div>

        </div>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        const swalOptions = (title, text, icon = 'success') => ({
            icon,
            title,
            text,
            showConfirmButton: false,
            timer: 1800,
            backdrop: true,
            toast: false,
            position: 'center',
            showClass: {
                popup: 'animate__animated animate__zoomIn'
            },
            hideClass: {
                popup: 'animate__animated animate__zoomOut'
            },
            customClass: {
                popup: 'swal2-popup-custom',
                title: 'swal2-title-custom',
                content: 'swal2-content-custom'
            }
        });

        @if (session('success'))
            Swal.fire(swalOptions('BERHASIL', '{{ session('success') }}', 'success'));
        @elseif (session('error'))
            Swal.fire(swalOptions('GAGAL', '{{ session('error') }}', 'error'));
        @endif
    </script>

    <!-- Animate.css for simple animations -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />

    <style>
        .swal2-popup-custom {
            font-size: 1.15rem !important;
            min-width: 360px;
            border-radius: 6px !important;
            box-shadow: 0 8px 30px rgba(0,0,0,0.15) !important;
        }
        .swal2-title-custom {
            font-size: 1.8rem !important;
            font-weight: 700 !important;
            margin-bottom: 0.2rem !important;
        }
        .swal2-content-custom {
            font-size: 1rem !important;
            color: #666 !important;
        }
        /* Style the success icon to match a soft circular green check */
        .swal2-icon.swal2-success {
            width: 94px;
            height: 94px;
            border: 6px solid rgba(111,217,111,0.25) !important;
            background: transparent !important;
            box-shadow: none !important;
            margin: 18px auto 8px auto !important;
            border-radius: 999px !important;
        }
        .swal2-icon.swal2-success::before,
        .swal2-icon.swal2-success::after {
            display: none !important; /* hide default pseudo elements */
        }
        /* Draw a green check using an inner svg-like pseudo-element */
        .swal2-icon.swal2-success::after {
            content: '';
            display: block;
            width: 40px;
            height: 20px;
            border-left: 6px solid #6fd96f;
            border-bottom: 6px solid #6fd96f;
            transform: rotate(-45deg) translate(6px, 6px);
            margin: 20px auto 0 auto;
        }
    </style>
</body>
</html>
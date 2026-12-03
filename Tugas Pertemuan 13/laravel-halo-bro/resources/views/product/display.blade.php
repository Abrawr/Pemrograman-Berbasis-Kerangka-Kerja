@extends('layouts.app')

@section('title', 'Display Product — ProductController@showAll')

@section('content')
    <section class="page-header">
        <h1>View display product siap</h1>
        <p class="lead">
            Halaman ini menghubungkan <code>ProductController::showAll()</code> dengan model <code>App\Models\Product</code>
            untuk menampilkan daftar produk ke view <code>resources/views/product/display.blade.php</code>.
        </p>
        <div class="meta-row">
            <span class="badge badge-accent">ProductController::showAll()</span>
            <span class="badge badge-ok">Total Item: {{ count($products) }}</span>
            <span class="badge">Model: App\Models\Product</span>
        </div>
    </section>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>SKU</th>
                    <th>Nama Produk</th>
                    <th>Kategori</th>
                    <th class="num">Harga (Rp)</th>
                    <th class="num">Stok</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $item)
                    <tr>
                        <td><code>{{ $item['sku'] }}</code></td>
                        <td>{{ $item['name'] }}</td>
                        <td>{{ $item['category'] }}</td>
                        <td class="num">{{ number_format($item['price'], 0, ',', '.') }}</td>
                        <td class="num">{{ $item['stock'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

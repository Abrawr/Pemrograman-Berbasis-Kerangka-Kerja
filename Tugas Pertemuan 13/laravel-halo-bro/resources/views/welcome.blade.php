@extends('layouts.app')

@section('title', 'Beranda Laravel MVC — Pertemuan 13 PBKK C')

@section('content')
    <section class="page-header">
        <h1>Eksplorasi Routing, Controller, Model, dan Blade View di Laravel</h1>
        <p class="lead">
            Implementasi latihan Pertemuan 13 Pemrograman Berbasis Kerangka Kerja (PBKK C) yang menggabungkan materi
            <strong>Pengenalan Laravel MVC</strong> dan latihan <strong>Halo, Bro!</strong> melalui route closure, controller, model, dan view Blade.
        </p>
        <div class="meta-row">
            <span class="badge badge-accent">Abrar Maulana (5025241125)</span>
            <span class="badge badge-ok">Laravel v{{ app()->version() }}</span>
            <span class="badge">PHP v{{ PHP_VERSION }}</span>
        </div>
    </section>

    <section class="grid-3">
        <article class="card">
            <span class="route-path">GET /helo</span>
            <h2>Route Closure: Hello World</h2>
            <p>Mengembalikan respons teks polos <code>Hello World</code> langsung dari fungsi closure di <code>routes/web.php</code>.</p>
            <a href="{{ route('route.helo') }}" class="btn btn-outline">Buka /helo</a>
        </article>

        <article class="card">
            <span class="route-path">GET /halo</span>
            <h2>Route Closure: Halo, bro</h2>
            <p>Implementasi rute pertama tutorial Halo Bro yang mengembalikan teks langsung <code>Halo, bro</code>.</p>
            <a href="{{ route('route.halo') }}" class="btn btn-outline">Buka /halo</a>
        </article>

        <article class="card">
            <span class="route-path">GET /hello</span>
            <h2>WelcomeController::beriSalam</h2>
            <p>Meneruskan permintaan ke controller <code>WelcomeController</code> untuk merender view Blade <code>hello.blade.php</code>.</p>
            <a href="{{ route('controller.hello') }}" class="btn btn-primary">Buka /hello</a>
        </article>

        <article class="card">
            <span class="route-path">GET /halo-juga</span>
            <h2>SiteController::haloJuga</h2>
            <p>Menggunakan controller <code>SiteController</code> untuk merender sub-view <code>site/halo_juga.blade.php</code>.</p>
            <a href="{{ route('controller.halo_juga') }}" class="btn btn-primary">Buka /halo-juga</a>
        </article>

        <article class="card">
            <span class="route-path">GET /product/display</span>
            <h2>ProductController::showAll</h2>
            <p>Mengambil katalog data dari <code>App\Models\Product</code> lalu menampilkannya di <code>product/display.blade.php</code>.</p>
            <a href="{{ route('product.display') }}" class="btn btn-primary">Buka /product/display</a>
        </article>
    </section>

    <section class="card">
        <h2>Alur Arsitektur MVC Laravel</h2>
        <p>Setiap HTTP request dipetakan di router sebelum diteruskan ke controller, mengambil data dari model bila diperlukan, lalu dirender oleh Blade template engine.</p>
        <div class="mvc-flow">
            <div class="mvc-step">
                <strong>1. Router (routes/web.php)</strong>
                <span>Mencocokkan URI masuk ke closure atau method controller.</span>
            </div>
            <div class="mvc-step">
                <strong>2. Controller (app/Http/Controllers)</strong>
                <span>Memproses logika permintaan pada WelcomeController, SiteController, dan ProductController.</span>
            </div>
            <div class="mvc-step">
                <strong>3. Model (app/Models/Product.php)</strong>
                <span>Menyediakan struktur entitas dan katalog data contoh untuk halaman produk.</span>
            </div>
            <div class="mvc-step">
                <strong>4. Blade View (resources/views)</strong>
                <span>Menghasilkan HTML terstruktur dengan layout bersama.</span>
            </div>
        </div>
    </section>
@endsection

@extends('layouts.app')

@section('title', 'Halo Juga — SiteController@haloJuga')

@section('content')
    <section class="page-header">
        <h1>Halo Juga, Bro!</h1>
        <p class="lead">
            Halaman ini merupakan implementasi latihan <strong>Halo, Bro! Membuat Halaman Web Pertama dengan Laravel</strong>
            yang dipetakan melalui <code>SiteController::haloJuga()</code> menuju view <code>site.halo_juga</code>.
        </p>
        <div class="meta-row">
            <span class="badge badge-accent">SiteController::haloJuga()</span>
            <span class="badge">View: resources/views/site/halo_juga.blade.php</span>
        </div>
    </section>

    <section class="grid-2">
        <article class="card">
            <h2>Perbedaan /halo dan /halo-juga</h2>
            <p>Rute <code>/halo</code> mengembalikan string teks langsung dari route closure, sedangkan <code>/halo-juga</code> memisahkan kontroler dan template Blade di dalam folder <code>views/site/</code>.</p>
            <span class="route-path">return view('site.halo_juga');</span>
        </article>

        <article class="card">
            <h2>Identitas Praktikum</h2>
            <p>Dikerjakan oleh <strong>Abrar Maulana</strong> (NRP <strong>5025241125</strong>) untuk mata kuliah Pemrograman Berbasis Kerangka Kerja Kelas C.</p>
            <div class="meta-row">
                <a href="{{ route('product.display') }}" class="btn btn-primary">Lihat Product Display</a>
                <a href="{{ route('home') }}" class="btn btn-outline">Kembali ke Beranda</a>
            </div>
        </article>
    </section>
@endsection

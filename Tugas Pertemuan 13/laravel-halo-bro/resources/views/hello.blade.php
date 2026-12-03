@extends('layouts.app')

@section('title', 'Hello — WelcomeController@beriSalam')

@section('content')
    <section class="page-header">
        <h1>Halo, Selamat Belajar Laravel!</h1>
        <p class="lead">
            Halaman ini dipanggil melalui <code>Route::get('/hello', [WelcomeController::class, 'beriSalam'])</code> dan
            merender berkas <code>resources/views/hello.blade.php</code>.
        </p>
        <div class="meta-row">
            <span class="badge badge-accent">WelcomeController::beriSalam()</span>
            <span class="badge">View: hello.blade.php</span>
        </div>
    </section>

    <section class="grid-2">
        <article class="card">
            <h2>Detail Handler Controller</h2>
            <p>Controller mewarisi kelas dasar <code>App\Http\Controllers\Controller</code> dan memanggil helper <code>view('hello')</code>.</p>
            <span class="route-path">app/Http/Controllers/WelcomeController.php</span>
        </article>

        <article class="card">
            <h2>Langkah Berikutnya</h2>
            <p>Bandingkan pemanggilan controller sederhana ini dengan halaman <code>/halo-juga</code> atau alur penuh Model-View-Controller di <code>/product/display</code>.</p>
            <div class="meta-row">
                <a href="{{ route('controller.halo_juga') }}" class="btn btn-primary">Lihat /halo-juga</a>
                <a href="{{ route('home') }}" class="btn btn-outline">Kembali ke Beranda</a>
            </div>
        </article>
    </section>
@endsection

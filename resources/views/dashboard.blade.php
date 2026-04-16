@extends('template.sidebar')
@section('title', 'Dashboard')

@section('content')
    <section class="hero-section text-center">
        <div class="container">
            <h1>Selamat Datang, {{ Auth::user()->name }}</h1>
            <p>Silahkan mulai mengelola data inventory.</p>
        </div>
    </section>
@endsection

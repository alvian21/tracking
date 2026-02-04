@extends('backend.main')

@section('title', 'Dashboard')

@section('dashboard', 'class=active')


@section('content')
    <section class="section">
        <div class="section-header">
            <h1>Selamat Datang, {{ auth()->user()->name }}</h1>
        </div>


    </section>
@endsection
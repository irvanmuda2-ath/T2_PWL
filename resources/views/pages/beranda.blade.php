@extends('pages.layout.template')

@section('title','Beranda')

@section('content')

<h2>Beranda</h2>

<div class="row">

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Produk</h5>
                <p>Informasi produk.</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Profil</h5>
                <p>Informasi profil.</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Tentang</h5>
                <p>Tentang perusahaan.</p>
            </div>
        </div>
    </div>

</div>

@endsection

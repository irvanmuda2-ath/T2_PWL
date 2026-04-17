@extends('pages.layout.template')

@section('title','Dashboard')

@section('content')

<div class="container-fluid">

    <!-- Judul -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Dashboard</h2>
    </div>

    <!-- Card Statistik -->
    <div class="row">

        <div class="col-md-3">
            <div class="card text-white bg-primary shadow">
                <div class="card-body">
                    <h5>Total Produk</h5>
                    <h3>120</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-success shadow">
                <div class="card-body">
                    <h5>Total User</h5>
                    <h3>50</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-warning shadow">
                <div class="card-body">
                    <h5>Total Pesanan</h5>
                    <h3>30</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card text-white bg-danger shadow">
                <div class="card-body">
                    <h5>Pendapatan</h5>
                    <h3>Rp 5jt</h3>
                </div>
            </div>
        </div>

    </div>

    <!-- Chart -->
    <div class="row mt-4">

        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header">
                    Penjualan Bulanan
                </div>
                <div class="card-body">
                    <canvas id="salesChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header">
                    User Baru
                </div>
                <div class="card-body">
                    <canvas id="userChart"></canvas>
                </div>
            </div>
        </div>

    </div>

    <!-- Tabel -->
    <div class="card shadow mt-4">

        <div class="card-header">
            Data Produk Terbaru
        </div>

        <div class="card-body">

            <table class="table table-striped">

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Laptop</td>
                        <td>Rp 10.000.000</td>
                        <td>5</td>
                    </tr>

                    <tr>
                        <td>2</td>
                        <td>Mouse</td>
                        <td>Rp 200.000</td>
                        <td>20</td>
                    </tr>

                    <tr>
                        <td>3</td>
                        <td>Keyboard</td>
                        <td>Rp 500.000</td>
                        <td>10</td>
                    </tr>
                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection

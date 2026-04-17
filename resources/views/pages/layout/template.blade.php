<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

    @include('pages.layout.navbar')

    <div class="container-fluid">
        <div class="row">

            @include('pages.layout.sidebar')

            <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4 mt-4">

                @yield('content')

            </div>

        </div>
    </div>

    @include('pages.layout.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('salesChart');

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                datasets: [{
                    label: 'Penjualan',
                    data: [12, 19, 3, 5, 2, 3],
                    backgroundColor: 'blue'
                }]
            }
        });

        const ctx2 = document.getElementById('userChart');

        new Chart(ctx2, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                datasets: [{
                    label: 'User',
                    data: [5, 10, 8, 15, 20, 25],
                    borderColor: 'green'
                }]
            }
        });

    </script>

</body>

</html>

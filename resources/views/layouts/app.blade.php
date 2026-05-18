<!DOCTYPE html>
<html>
<head>
    <title>Vegetable CRUD System</title>

    <!-- Simple Bootstrap CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .navbar {
            background-color: #2ecc71;
        }

        .navbar a {
            color: white !important;
            font-weight: bold;
        }

        .container-box {
            margin-top: 30px;
            background: white;
            padding: 20px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<nav class="navbar navbar-expand-lg px-3">
    <a class="navbar-brand" href="/vegetables">🥕 Vegetable System</a>

    <div class="ms-auto">
        <a href="/vegetables" class="btn btn-dark btn-sm">Home</a>
        <a href="/vegetables/create" class="btn btn-dark btn-sm">+ Add</a>
    </div>
</nav>

<!-- CONTENT -->
<div class="container container-box">

    @yield('content')

</div>

</body>
</html>
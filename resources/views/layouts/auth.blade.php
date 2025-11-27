<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Struk')</title>

  <!-- CSS Purple Admin -->
  <link rel="stylesheet" href="{{ asset('assets/vendors/mdi/css/materialdesignicons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/ti-icons/css/themify-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
  <link rel="shortcut icon" href="{{ asset('assets/images/favicon.png')}}" />

  <style>
    html, body {
      height: 100%;
      margin: 0;
      overflow: hidden; /* hilangkan scroll body */
      background: #ffffff;
      font-family: 'Helvetica', sans-serif;
    }

    body {
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 10px; /* beri sedikit jarak untuk layar kecil */
      box-sizing: border-box;
    }

    .login-card {
      width: 100%;
      max-width: 500px; /* lebar card */
      border-radius: 15px;
      padding: 20px;
      background: #ffffff;
      box-shadow: 0 8px 30px rgba(0,0,0,0.1);
      color: #333333;
      max-height: 100%; /* pastikan tidak melebihi viewport */
      overflow-y: auto; /* scroll jika konten terlalu banyak */
      box-sizing: border-box;
    }

    input.form-control {
      border-radius: 10px;
      border: 1px solid #ccc;
      background: #f9f9f9;
      color: #333;
    }

    input.form-control::placeholder {
      color: #999;
    }

    input.form-control:focus {
      border-color: #9b59b6;
      background: #fff;
      box-shadow: 0 0 8px rgba(155, 89, 182, 0.2);
    }

    .btn-login {
      background-color: #9b59b6;
      color: white;
      font-weight: bold;
      transition: 0.3s;
      border-radius: 10px;
    }

    .btn-login:hover {
      background-color: #8e44ad;
    }

    a {
      color: #9b59b6;
      text-decoration: none;
    }

    a:hover {
      text-decoration: underline;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 10px;
    }

    table th, table td {
      border: 1px solid #ddd;
      padding: 8px;
      text-align: left;
    }

    table th {
      background-color: #f2f2f2;
    }
  </style>
</head>
<body>
  <div class="login-card">
    @yield('content')
  </div>

  <!-- JS -->
  <script src="{{ asset('assets/vendors/js/vendor.bundle.base.js')}}"></script>
</body>
</html>

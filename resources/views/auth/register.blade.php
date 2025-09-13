@php
    $redirectUrl = '/'; // default

    if (auth()->check()) {
        if (auth()->user()->role === 'admin') {
            $redirectUrl = route('dashboard'); // halaman admin
        } elseif (auth()->user()->role === 'user') {
            $redirectUrl = route('users.index'); // halaman user
        }
    }
@endphp

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link rel="icon" href="/docs/4.0/assets/img/favicons/favicon.ico">
    <title>404 - Page Not Found {{ $school->school }}</title>
    <link rel="preload" href="https://itb.ac.id/assets/css/bootstrap.min.css" as="style" onload="this.rel='stylesheet'">
    <link rel="stylesheet" href="https://itb.ac.id/assets/css/all-style.min.css" as="style"onload="this.rel='stylesheet'">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('frontend/logoh-removebg.png') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('frontend/logoh-removebg.png') }}">

          <style type="text/css">
            html, body {
                  height: 100%;
            }

            body {
              display: -ms-flexbox;
              display: -webkit-box;
              display: flex;
              -ms-flex-align: center;
              -ms-flex-pack: center;
              -webkit-box-align: center;
              align-items: center;
              -webkit-box-pack: center;
              justify-content: center;
              padding-top: 40px;
              padding-bottom: 40px;
              background-color: #f5f5f5;
            }

            .box-error {
              width: 100%;
              max-width: 330px;
              padding: 15px;
              margin: 0 auto;
            }
          </style>
  </head>
  <body class="text-center">
    <form class="box-error">
      <h1 class="fw-bold m-0" style="font-size: 4rem">404</h1>
            <h2 class="fw-semibold mb-2">Page not found</h2>
            <p>The page you are looking for <br>doesn't exist or has been moved<br><a href="{{ $redirectUrl }}" title="back" class="btn block-more-03 fs-7 mt-3">Go back</a></p>
    </form>
  </body>
</html>
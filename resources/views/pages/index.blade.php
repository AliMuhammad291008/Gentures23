<!doctype html>
<html lang="id">  

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta name="description" content="Gentures23" />
  <meta name="keywords"
    content="Gentures, Gentures23, 23gentures, angkatan23,angkatan 23 Gentures, Gentures Al-Zaytun" />
  <title>Gentures</title>
  <link rel="shortcut icon" href="{{ asset('img/log_gen3.webp') }}" />
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
    rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>

<body class="page-beranda">
  @include('layouts.nav')
  <main>
  @include('layouts.kenangan_index')
  @include('layouts.organisasi_index')
  @include('layouts.pelajar_index')
  @include('layouts.berita_index')
  @include('layouts.videodoc_index')
 @if (session()->has('no_id'))
    <div class="kontainerform">
      <div class="kotakform efect">
        <div>
          <h2>Hai Gentures!!</h2>
          <p>Isi Identitas dirimu di sini ya, ini buat Buku Alumni Angkatan kita</p>
        </div>
        <a href="https://docs.google.com/forms/d/e/1FAIpQLSdVZ_k-pNWkgxd9VZKG_NzI-JwLH9d-Gh_RtHgR2ZCMS___Dg/viewform?usp=publish-editor"
           target="_blank" class="tomblform">Klik</a>
      </div>
    </div>
  @endif
  @include('layouts.saran_index')
</main>
 @include('layouts.footer')
</body>
</html>
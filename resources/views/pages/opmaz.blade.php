<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <meta name="description" content="Gentures23" />
    <meta
      name="keywords"
      content="Gentures, Gentures23, 23gentures, angkatan23,angkatan 23 Gentures, Gentures Al-Zaytun"
    />
    <title>Gentures</title>
    <link rel="shortcut icon" href="{{ asset('img/log_gen3.webp') }}" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  </head>
  <body class="opm">
  @include('layouts.nav') 
    <main class="opmaz-page-wrapper">
      
      <button onclick="topFunction()" id="myBtn" title="Go to top">↑</button>

    <img src="{{ asset('img/opm.webp') }}" class="awalopmaz" alt="opmaz" loading="lazy" />

      @include('layouts.opmaz.tagopmaz')
      <section class="bagan-container">
        
      @include('layouts.opmaz.presiden')
      @include('layouts.opmaz.sekab')
      @include('layouts.opmaz.kemenkeu')
      @include('layouts.opmaz.ukas')
      @include('layouts.opmaz.kemenekonomi')
      @include('layouts.opmaz.kemenperibadatan')
      @include('layouts.opmaz.kemenditham')
      @include('layouts.opmaz.kemensora')
      @include('layouts.opmaz.kkkpu')
      @include('layouts.opmaz.kpst')
      @include('layouts.opmaz.kpl')
      @include('layouts.opmaz.kemenip')
      @include('layouts.opmaz.kpb')
      </section>
    </main>
    @include('layouts.footer')
  </body>
</html>

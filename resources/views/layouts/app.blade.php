<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8" />
    <meta content="width=device-width, initial-scale=1" name="viewport" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <title>@yield('title', 'Intelligence & Security Studies — IUO')</title>
    <meta content="Igbinedion University, Okada" name="author" />
    <meta content="@yield('description', 'Department of Intelligence & Security Studies, Igbinedion University, Okada.')" name="description" />
    <meta content="@yield('title', 'Intelligence & Security Studies — IUO')" property="og:title" />
    <meta content="@yield('description', 'Department of Intelligence & Security Studies, Igbinedion University, Okada.')" property="og:description" />
    <meta content="website" property="og:type" />
    <meta content="{{ url()->current() }}" property="og:url" />
    <meta content="summary_large_image" name="twitter:card" />
    <link rel="canonical" href="{{ url()->current() }}" />
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="anonymous" href="https://fonts.gstatic.com" rel="preconnect" />
    <link href="{{ asset('images/favicon.png') }}" rel="icon" type="image/png" />
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
  </head>
  <body>
    <div class="department-site">
      @include('partials.utility-bar')
      @include('partials.header')
      <main>
        @yield('content')
      </main>
      @include('partials.footer')
    </div>
    <script src="{{ asset('js/script.js') }}"></script>
  </body>
</html>

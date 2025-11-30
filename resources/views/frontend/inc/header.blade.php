<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guliyevs</title>
  <meta name="description" content="{{ $seo['description'] ?? '' }}">
<meta name="keywords" content="{{ $seo['keywords'] ?? '' }}">
<meta name="robots" content="{{ $seo['robots'] ?? '' }}">
<meta name="author" content="{{ config('app.name', '') }}">

{{-- Twitter --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:site" content="@twitterkullaniciadi">
<meta name="twitter:creator" content="@twitterkullaniciadi">
<meta name="twitter:title" content="{{ $seo['title'] ?? '' }}">
<meta name="twitter:description" content="{{ $seo['description'] ?? '' }}">
<meta name="twitter:image" content="{{ $seo['image'] ?? '' }}">
<meta name="twitter:image:alt" content="{{ $seo['image_alt'] ?? '' }}">

{{-- Open Graph --}}
<meta property="og:title" content="{{ $seo['title'] ?? '' }}" />
<meta property="og:description" content="{{ $seo['description'] ?? '' }}" />
<meta property="og:type" content="website" />
<meta property="og:url" content="{{ $seo['url'] ?? url()->current() }}" />
<meta property="og:image" content="{{ $seo['image'] ?? '' }}" />
<meta property="og:canonical" content="{{ $seo['canonical'] ?? '' }}" />
<meta property="og:site_name" content="{{ config('app.name', '') }}" />






    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset("frontend/css/frontend/style2.css") }}">
</head>

<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between w-100">
                <a class="navbar-brand" href="{{ route("home") }}  ">
                    <i class="bi bi-code-slash"></i> Guliyevs
                </a>
                <div class="d-flex align-items-center">
                    <div class="language-selector d-lg-none me-2">
                        <select id="languageSelectMobile">
                           <option value="en">EN</option>
                            <option value="az">AZ</option>
                            <option value="ru">RU</option>
                        </select>
                    </div>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>
            </div>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href=" {{ route('home') }} ">   @lang('home.Home')  </a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#about">  @lang("home.About") </a></li>
                    <li class="nav-item"><a class="nav-link" href=" {{ route('services') }} ">  @lang("home.Services")    </a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('projects') }}">  @lang("home.Projects")    </a></li>

                    <li class="nav-item"><a class="nav-link" href="{{ route('comments') }}">   @lang("home.Comments")    </a></li>

                    <li class="nav-item"><a class="nav-link" href="#contact">  @lang("home.Contact")   </a></li>
                </ul>
                <div class="language-selector d-none d-lg-block">
                    <select id="languageSelectDesktop">
                        <option value="en">EN</option>
                        <option value="az">AZ</option>
                        <option value="ru">RU</option>

                    </select>
                </div>
            </div>

        </div>
    </nav>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const langSelect = document.getElementById('languageSelectDesktop');

        // Mevcut dili seçili yap
        const currentLocale = "{{ app()->getLocale() }}";
        if (langSelect) {
            langSelect.value = currentLocale;
        }

        // Değişince yönlendir
        langSelect.addEventListener('change', function () {
            const selectedLang = this.value;
            window.location.href = "/lang/" + selectedLang;
        });
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const langSelect = document.getElementById('languageSelectMobile');

        // Mevcut dili seçili yap
        const currentLocale = "{{ app()->getLocale() }}";
        if (langSelect) {
            langSelect.value = currentLocale;
        }

        // Değişince yönlendir
        langSelect.addEventListener('change', function () {
            const selectedLang = this.value;
            window.location.href = "/lang/" + selectedLang;
        });
    });
</script>

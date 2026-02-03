<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-133158968-1"></script>
<script>
    window.dataLayer = window.dataLayer || [];

    function gtag() {
        dataLayer.push(arguments);
    }
    gtag('js', new Date());

    gtag('config', 'UA-133158968-1');
</script>
<!-- End Google Tag Manager -->

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title')</title>

<meta name="_token" content="{{ csrf_token() }}">
<meta name="author" content="CERĪBA-DVG, SIA">
<meta name="keywords" content="@yield('keywords')">
<meta name="description" content="@yield('description')">
<meta name="google-site-verification" content="Wll6tJrtISKUCvSEL38EAkTP3U07WyfdXVMovOaFyQI">

<link rel="shortcut icon" href="/favicon-32x32.png">
<link href="https://fonts.googleapis.com/css?family=Lato:100" rel="stylesheet" type="text/css">
<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
<link rel="stylesheet" href="{{ asset('css/custom.css') }}" type="text/css">
{{-- <link rel="stylesheet" href="{{ asset('css/animate.css') }}" type="text/css"> --}}
{{-- <link rel="stylesheet" href="{{ asset('css/bootstrap-social.css') }}" type="text/css"> --}}
{{-- <link rel="stylesheet" href="{{ asset('css/hover.css') }}" type="text/css"> --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<!-- JS -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.2.4/jquery.min.js"></script>
<!-- BOOTSTRAP -->
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"
    integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous">
</script>

<link rel="canonical" href="@yield('canonical')">

<!-- Structured data - LocalBusiness -->
<script type="application/ld+json">
    {
    "@context": "https://schema.org",
    "@type": "Restaurant",

    "image": [
    "https://banketiem.lv/images/slider/banketi.jpg",
    "https://banketiem.lv/images/slider/svinibu-galdi.jpg",
    "https://banketiem.lv/images/slider/bankets.jpg"
    "https://banketiem.lv/images/slider/banketi-riga.jpg"
    ],

    "@id": "https://banketiem.lv/",
    "name": "Banketi Bolderājā",
    "url": "https://banketiem.lv",
    "telephone": "+371 29613149",

    "menu": "https://banketiem.lv/banketi-cenas",
    "acceptsReservations": "True",
    "priceRange": "$",
    "currenciesAccepted": "EUR",
    "paymentAccepted": "skaidra nauda, bankas pārskaitījums",
    "servesCuisine": "Restorānu kvalitāte",

    "contactPoint" : [
        { "@type" : "ContactPoint",
            "contactType" : "reservations",
            "telephone" : "+371 29613149",
            "email" : "ceriba-dvg@inbox.lv",
            "hoursAvailable" : "I - VII; 08:00 - 19:00"
        }
    ],

    "address": {
    "@type": "PostalAddress",
    "streetAddress": "Daugavgrīvas šoseja 9a",
    "addressRegion": "Bolderāja",
    "addressLocality": "Rīga",
    "addressCountry": "Latvija",
    "postalCode": "LV-1016"
    },

    "geo": {
    "@type": "GeoCoordinates",
    "latitude": 57.019500,
    "longitude": 24.054800
    }


}
</script>

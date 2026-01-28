<!DOCTYPE html>
<!--
Author: Keenthemes
Product Name: Metronic - Bootstrap 5 HTML, VueJS, React, Angular & Laravel Admin Dashboard Theme
Purchase: https://1.envato.market/EA4JP
Website: http://www.keenthemes.com
Contact: support@keenthemes.com
Follow: www.twitter.com/keenthemes
Dribbble: www.dribbble.com/keenthemes
Like: www.facebook.com/keenthemes
License: For each use you must have a valid license purchased only from above link in order to legally use the theme for your project.
-->
<html>
    <!--begin::Head-->

    <head>
        <base href="../../../">
        <title>Aboutalaat Login</title>
        <meta charset="utf-8" />
        <meta name="description" content="Prifix" />
        <meta name="keywords" content="Prifix" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <meta property="og:locale" content="ar_EG" />
        <meta property="og:type" content="article" />
        <meta property="og:title" content="Prifix" />
        <meta property="og:url" content="https://elinkegypt.com" />
        <meta property="og:site_name" content="Prifix" />
        <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@200;300;400;500;700;800;900&display=swap" rel="stylesheet">
        <link rel="canonical" href="https://elinkegypt.com" />
        <link rel="shortcut icon" href="{{asset('themes/theme_back/assets/media/logos/favicon.png')}}" />
        <!--begin::Fonts-->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
        <!--end::Fonts-->
        <!--begin::Global Stylesheets Bundle(used by all pages)-->
        <link href="{{asset('themes/theme_back/assets/plugins/global/plugins.bundle.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('themes/theme_back/assets/css/style.bundle.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{ asset('themes/theme_back/assets/css/prifix.css')}}" rel="stylesheet" type="text/css" />

        <!--end::Global Stylesheets Bundle-->
       
    </head>
    <!--end::Head-->
    <!--begin::Body-->

    <body id="kt_body" class="bg-dark">
        <!--begin::Main-->
        <!--begin::Root-->
        <div class="d-flex flex-column flex-root">
            <!--begin::Authentication - Sign-in -->
            <div class="d-flex flex-column flex-column-fluid bgi-position-y-bottom position-x-center bgi-no-repeat bgi-size-contain bgi-attachment-fixed" >
                <!--begin::Content-->
                {{ $slot }}

            </div>
            <!--end::Root-->
            <!--end::Main-->
            <!--begin::Javascript-->
            <script>
                var hostUrl = "assets/";
            </script>
            <!--begin::Global Javascript Bundle(used by all pages)-->
            <script src="{{asset('themes/theme_back/assets/plugins/global/plugins.bundle.js')}}"></script>
            <script src="{{asset('themes/theme_back/assets/js/scripts.bundle.js')}}"></script>
            <!--end::Global Javascript Bundle-->
            <!--begin::Page Custom Javascript(used by this page)-->
            <script src="{{asset('themes/theme_back/assets/js/custom/authentication/sign-in/general.js')}}"></script>
            <!--end::Page Custom Javascript-->
            <!--end::Javascript-->
    </body>
    <!--end::Body-->

</html>
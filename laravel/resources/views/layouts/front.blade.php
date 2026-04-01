<!DOCTYPE html>
<html lang="zh-cn">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="renderer" content="webkit">
    <meta http-equiv="X-UA-Compatible" content="IE=Edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="apple-mobile-web-app-title" content="">
    <meta name="apple-mobile-web-app-capable" content="no">
    <meta name="apple-mobile-web-app-status-bar-style" content="black">
    <link rel="apple-touch-icon" sizes="152x152" href="https://expert.chuqi.com/images/logo-icon.png">
    <title>@yield('title', '推荐方案')</title>
    <meta name="keywords" content="@yield('keywords', '')">
    <meta name="description" content="@yield('description', '')">
    <link rel="stylesheet" href="/files/aio.css">
    <link rel="stylesheet" href="/files/app.cqty.css">
    <link rel="stylesheet" type="text/css" media="screen and (max-width: 960px)" href="/files/aio.h5.css">
    <link rel="stylesheet" type="text/css" media="screen and (max-width: 960px)" href="/files/app.cqty.h5.css">
    <link rel="stylesheet" href="/files/app.cqty.user.css">
    <link rel="stylesheet" type="text/css" media="screen and (max-width: 960px)" href="/files/app.cqty.user.h5.css">
    <link rel="stylesheet" type="text/css" href="/files/app.common.css">
    @stack('styles')
    <script type="text/javascript" src="/files/jquery-3.4.1.min.js" ai-check="jQuery"></script>
    <script type="text/javascript" src="/files/ai-min.js" ai-check="jWebAi.version"></script>
    <script type="text/javascript" src="/files/app.main-min.js"></script>
    <script src="/files/lazyload-2.0.0.js"></script>
    <link rel="stylesheet" type="text/css" href="/files/swiper-bundle.min.css">
    <script type="text/javascript" src="/files/swiper-bundle.min.js"></script>
    @stack('head-scripts')
</head>

<body class="aio" data-h5-page="{{ $h5Page ?? 'personal-content' }}">
    <div class="aio-body" data-channe-id="3">
        @include('partials.header')

        @yield('content')

        @include('partials.footer')
    </div>
    <script src="/files/showdown.min.js"></script>
    <script src="/files/userChat-min.js" defer="defer"></script>
    @stack('scripts')
</body>

</html>

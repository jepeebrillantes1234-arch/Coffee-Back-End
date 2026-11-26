<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="@yield('meta_description', 'Public information for KJM Coffee Shop customers.')">
    <title>@yield('title') | KJM Coffee Shop</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=dm-sans:400,500,600,700|playfair-display:600,700" rel="stylesheet">
    <style>
        :root{color-scheme:light;--coffee:#3b2118;--coffee-deep:#281710;--caramel:#b86a2c;--cream:#fbf7f1;--paper:#fffdfa;--ink:#30231d;--muted:#71645c;--line:#eadfd4;--gold:#d8a86e}
        *{box-sizing:border-box}html{scroll-behavior:smooth}body{margin:0;background:var(--cream);color:var(--ink);font-family:'DM Sans',Arial,sans-serif;line-height:1.65}
        a{color:#75451f}a:hover{color:var(--coffee-deep)}.site-header{background:var(--coffee);color:#fff8ef;border-bottom:4px solid var(--gold)}
        .header-inner,.footer-inner{width:min(1120px,calc(100% - 36px));margin:auto}.header-inner{min-height:86px;display:flex;align-items:center;justify-content:space-between;gap:24px}
        .brand{display:inline-flex;align-items:center;gap:12px;color:#fff8ef;text-decoration:none}.brand img{width:52px;height:52px;object-fit:contain;border-radius:50%;background:#fff8ef;padding:4px}.brand strong{display:block;font:700 20px/1.15 'Playfair Display',Georgia,serif}.brand small{display:block;margin-top:4px;color:#e6d2bd;font-size:12px;letter-spacing:.05em}
        .site-nav{display:flex;flex-wrap:wrap;justify-content:flex-end;gap:8px}.site-nav a{padding:8px 12px;border-radius:999px;color:#f7eade;text-decoration:none;font-size:13px;font-weight:600}.site-nav a:hover,.site-nav a[aria-current="page"]{background:#ffffff1c;color:#fff}
        main{width:min(920px,calc(100% - 36px));margin:38px auto 56px}.page-heading{padding:30px clamp(22px,5vw,46px);border:1px solid #e7d6c5;border-radius:20px;background:linear-gradient(125deg,#fffdfa,#f6ebdd);box-shadow:0 12px 32px #4024170d}.eyebrow{margin:0 0 8px;color:#98623c;font-size:12px;font-weight:700;letter-spacing:.13em;text-transform:uppercase}h1{margin:0;color:var(--coffee);font:700 clamp(30px,5vw,42px)/1.15 'Playfair Display',Georgia,serif}.intro{max-width:720px;margin:12px 0 0;color:var(--muted);font-size:16px}
        .page-content{margin-top:18px;padding:clamp(22px,5vw,44px);border:1px solid var(--line);border-radius:20px;background:var(--paper);box-shadow:0 12px 32px #4024170a}.page-content h2{margin:30px 0 8px;color:var(--coffee);font-size:20px;line-height:1.3}.page-content h2:first-child{margin-top:0}.page-content p,.page-content li{color:#51453e;font-size:15px}.page-content ul{padding-left:22px}.page-content li+li{margin-top:7px}.notice{margin:22px 0;padding:16px 18px;border-left:4px solid var(--caramel);border-radius:8px;background:#f8efe5;color:#49372b}.contact-card{margin-top:26px;padding:18px;border:1px solid var(--line);border-radius:14px;background:#fcf7f1}
        footer{background:var(--coffee-deep);color:#f4e9dc}.footer-inner{display:flex;justify-content:space-between;align-items:center;gap:20px;padding:24px 0;font-size:13px}.footer-inner p{margin:0}.footer-inner a{color:#f0c78f}
        @media(max-width:700px){.header-inner{align-items:flex-start;flex-direction:column;padding:16px 0;gap:12px}.site-nav{justify-content:flex-start;width:100%;gap:2px}.site-nav a{padding:7px 9px;font-size:12px}.brand img{width:46px;height:46px}main{margin-top:22px}.page-heading,.page-content{border-radius:15px}.footer-inner{align-items:flex-start;flex-direction:column;gap:8px}}
        @media(prefers-reduced-motion:reduce){html{scroll-behavior:auto}}
    </style>
</head>
<body>
    <header class="site-header">
        <div class="header-inner">
            <a class="brand" href="{{ route('legal.privacy-policy') }}" aria-label="KJM Coffee Shop public information">
                <img src="{{ asset('logo1.png') }}" alt="KJM Coffee Shop logo">
                <span><strong>KJM Coffee Shop</strong><small>Customer information</small></span>
            </a>
            <nav class="site-nav" aria-label="Legal information">
                <a href="{{ route('legal.privacy-policy') }}" @if(request()->routeIs('legal.privacy-policy')) aria-current="page" @endif>Privacy Policy</a>
                <a href="{{ route('legal.terms-of-service') }}" @if(request()->routeIs('legal.terms-of-service')) aria-current="page" @endif>Terms of Service</a>
                <a href="{{ route('legal.data-deletion') }}" @if(request()->routeIs('legal.data-deletion')) aria-current="page" @endif>Data Deletion</a>
            </nav>
        </div>
    </header>
    <main>
        <section class="page-heading">
            <p class="eyebrow">KJM Coffee Shop</p>
            <h1>@yield('heading')</h1>
            <p class="intro">@yield('intro')</p>
        </section>
        <article class="page-content">
            @yield('content')
        </article>
    </main>
    <footer>
        <div class="footer-inner">
            <p>&copy; {{ date('Y') }} KJM Coffee Shop</p>
            <p>Questions? <a href="mailto:jepeebrillantes1234@gmail.com">jepeebrillantes1234@gmail.com</a></p>
        </div>
    </footer>
</body>
</html>

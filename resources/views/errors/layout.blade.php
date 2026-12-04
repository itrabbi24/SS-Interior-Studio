@php
    // Branded error page. Self-contained CSS (works even if the Vite build or DB is unavailable).
    // When APP_DEBUG=true the technical details are shown in a panel BELOW the friendly page.
    $code = $code ?? (isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : 500);
    $ref = \App\Support\ErrorReporter::$ref;
    $debug = config('app.debug') && isset($exception) && $code >= 500;
    try { $site = \App\Support\SiteSettings::get('general.site_name') ?: config('app.name'); } catch (\Throwable) { $site = config('app.name'); }
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $code }} · {{ $title }} | {{ $site }}</title>
    <link rel="icon" href="/favicon.png">
    <script>try{var t=localStorage.getItem('theme');if(t==='dark'||(t!=='light'&&matchMedia('(prefers-color-scheme: dark)').matches))document.documentElement.classList.add('dark')}catch(e){}</script>
    <style>
        :root{--bg:#faf7f2;--card:#fff;--ink:#1b2422;--muted:#6b6f69;--line:#e7e1d6;--brand:#1f4d47;--gold:#c49a5a}
        .dark{--bg:#0e1716;--card:#15201e;--ink:#eee9df;--muted:#9aa19b;--line:#24302e;--brand:#7fb3aa;--gold:#d8b57f}
        *{box-sizing:border-box}body{margin:0;font-family:Inter,ui-sans-serif,system-ui,sans-serif;background:var(--bg);color:var(--ink);min-height:100vh}
        .wrap{min-height:100vh;display:grid;place-items:center;padding:48px 20px;position:relative;overflow:hidden}
        .blob{position:absolute;border-radius:50%;filter:blur(70px);opacity:.35}.b1{width:420px;height:420px;background:var(--brand);top:-160px;left:-120px}.b2{width:360px;height:360px;background:var(--gold);bottom:-140px;right:-100px}
        .box{position:relative;text-align:center;max-width:560px}
        .code{font-family:Fraunces,Georgia,serif;font-size:clamp(88px,18vw,150px);line-height:1;color:var(--brand);letter-spacing:-.04em;margin:0}
        .code em{color:var(--gold);font-style:italic}
        h1{font-family:Fraunces,Georgia,serif;font-weight:500;font-size:clamp(26px,4vw,36px);margin:14px 0 10px}
        p{color:var(--muted);line-height:1.65;margin:0 auto;max-width:440px}
        svg.ill{width:190px;height:auto;color:var(--gold);margin:0 auto 6px;display:block}
        svg.ill path,svg.ill line,svg.ill rect{stroke-dasharray:500;stroke-dashoffset:500;animation:d 2.6s ease forwards}
        @keyframes d{to{stroke-dashoffset:0}}@keyframes f{50%{transform:translateY(-8px)}}.float{animation:f 5s ease-in-out infinite}
        .btns{display:flex;gap:10px;justify-content:center;flex-wrap:wrap;margin-top:28px}
        a.btn{display:inline-flex;align-items:center;gap:8px;padding:12px 22px;border-radius:999px;font-size:14px;font-weight:600;text-decoration:none;transition:.25s}
        .p{background:var(--brand);color:#fff}.dark .p{color:#0e1716}.p:hover{transform:translateY(-2px);box-shadow:0 10px 25px -10px var(--brand)}
        .g{border:1px solid var(--line);color:var(--ink)}.g:hover{border-color:var(--gold)}
        .ref{display:inline-block;margin-top:22px;font-size:12px;color:var(--muted);border:1px dashed var(--line);border-radius:999px;padding:6px 14px}
        .ref b{color:var(--ink);font-family:ui-monospace,monospace;letter-spacing:.06em}
        .dbg{max-width:1100px;margin:0 auto 48px;padding:0 20px}
        .dbg details{background:var(--card);border:1px solid var(--line);border-radius:18px;overflow:hidden}
        .dbg summary{cursor:pointer;padding:16px 20px;font-weight:600;display:flex;gap:10px;align-items:center}
        .tag{background:#d33;color:#fff;font-size:11px;padding:3px 8px;border-radius:6px}
        .dbg .m{padding:0 20px 14px;font-family:ui-monospace,monospace;font-size:14px;color:#d33;word-break:break-word}
        .dbg .loc{padding:0 20px 14px;font-size:13px;color:var(--muted);font-family:ui-monospace,monospace}
        .dbg pre{margin:0;padding:18px 20px;background:var(--bg);border-top:1px solid var(--line);font-size:12px;line-height:1.6;overflow:auto;max-height:420px}
    </style>
</head>
<body>
<main class="wrap">
    <div class="blob b1"></div><div class="blob b2"></div>
    <div class="box">
        <svg class="ill float" viewBox="0 0 220 140" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" aria-hidden="true">
            @yield('illustration')
            <line x1="10" y1="132" x2="210" y2="132"/>
        </svg>
        <p class="code">{!! preg_replace('/(\d)$/', '<em>$1</em>', (string) $code) !!}</p>
        <h1>{{ $title }}</h1>
        <p>{{ $text }}</p>
        <div class="btns">
            <a class="btn p" href="/">Back to home →</a>
            @hasSection('second') @yield('second') @else <a class="btn g" href="/contact-us">Contact us</a> @endif
        </div>
        @if($ref)<div class="ref">Error reference: <b>{{ $ref }}</b> — please mention it if you contact us.</div>@endif
    </div>
</main>

@if($debug)
<section class="dbg">
    <details open>
        <summary><span class="tag">DEBUG</span> {{ get_class($exception) }} <span style="color:var(--muted);font-weight:400;font-size:12px">— visible only because APP_DEBUG=true</span></summary>
        <div class="m">{{ $exception->getMessage() }}</div>
        <div class="loc">{{ \Illuminate\Support\Str::after($exception->getFile(), base_path().DIRECTORY_SEPARATOR) }}:{{ $exception->getLine() }} · {{ request()->method() }} {{ request()->fullUrl() }}</div>
        <pre>{{ $exception->getTraceAsString() }}</pre>
    </details>
</section>
@endif
</body>
</html>

@php
    $analytics = config('site.analytics.script');
    $ads = config('site.ads.enabled') ? config('site.ads.script') : null;
    $scripts = array_values(array_filter([
        $analytics ? ['src' => $analytics, 'domain' => config('site.analytics.domain')] : null,
        $ads ? ['src' => $ads] : null,
    ]));
@endphp
@if ($analytics || $ads)
<div id="consent-banner" hidden class="fixed inset-x-0 bottom-0 z-50 border-t border-slate-200 bg-white p-4 shadow-lg" role="dialog" aria-label="Cookie and tracking consent">
    <div class="container-site flex flex-wrap items-center gap-3 text-sm">
        <p class="min-w-60 flex-1">We’d like to use {{ $analytics ? 'analytics' : '' }}{{ $analytics && $ads ? ' and ' : '' }}{{ $ads ? 'advertising scripts' : '' }} to improve the site. Nothing loads unless you accept. <a class="underline" href="{{ url('/privacy') }}">Privacy policy</a>.</p>
        <button type="button" id="consent-decline" class="s-btn-ghost">Decline</button>
        <button type="button" id="consent-accept" class="s-btn">Accept</button>
    </div>
</div>
<script>
(function () {
    var KEY = 'consent', banner = document.getElementById('consent-banner');
    var scripts = {!! json_encode($scripts, JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES) !!};
    function load() {
        scripts.forEach(function (s) {
            var el = document.createElement('script'); el.src = s.src; el.defer = true;
            if (s.domain) el.setAttribute('data-domain', s.domain);
            document.head.appendChild(el);
        });
        document.querySelectorAll('[data-ad-slot]').forEach(function (n) { n.hidden = false; });
    }
    function get() { try { return localStorage.getItem(KEY); } catch (e) { return null; } }
    function set(v) { try { localStorage.setItem(KEY, v); } catch (e) {} }
    var c = get();
    if (c === 'granted') load(); else if (c === null && banner) banner.hidden = false;
    if (banner) {
        document.getElementById('consent-accept').onclick = function () { set('granted'); banner.hidden = true; load(); };
        document.getElementById('consent-decline').onclick = function () { set('denied'); banner.hidden = true; };
    }
    window.reopenConsent = function () { if (banner) banner.hidden = false; };
})();
</script>
@endif

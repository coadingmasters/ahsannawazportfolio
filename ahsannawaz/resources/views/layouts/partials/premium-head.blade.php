{{-- Fonts and the motion switch shared by the pages with the 3D design. --}}
<link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('fonts/newsreader-latin.woff2') }}">
<link rel="preload" as="font" type="font/woff2" crossorigin href="{{ asset('fonts/figtree-latin.woff2') }}">
{{-- Entrance animations start hidden only when scripts run. If the script
     file never arrives, the class comes off again and everything shows. --}}
<script>
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.documentElement.classList.add('js');
        setTimeout(function () { if (!window.homeReady) document.documentElement.classList.remove('js'); }, 4000);
    }
</script>

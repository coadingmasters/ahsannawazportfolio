<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#050811">
    <title>@yield('title', 'Dashboard') | Admin</title>
    <link rel="icon" href="{{ asset('images/brand/favicon-32.png') }}" sizes="32x32" type="image/png">
    <link rel="manifest" href="/admin.webmanifest">
    <link rel="apple-touch-icon" href="{{ asset('images/brand/apple-touch-icon.png') }}">
    <link rel="preload" href="/fonts/figtree-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/fonts/newsreader-latin.woff2" as="font" type="font/woff2" crossorigin>
    @css('dist/css/page-admin.css')
</head>
@php
    $menu = [
        ['Dashboard', 'grid', 'admin.dashboard', 'admin.dashboard'],
        ['Projects', 'folder', 'admin.projects.index', 'admin.projects.*'],
        ['Blog Articles', 'doc', 'admin.posts.index', 'admin.posts.*'],
        ['Meetings', 'date', 'admin.meetings.index', 'admin.meetings.*'],
        ['Messages', 'mail', 'admin.messages.index', 'admin.messages.*'],
        ['Testimonials', 'quote', 'admin.testimonials.index', 'admin.testimonials.*'],
        ['Skills', 'bars', 'admin.skills.index', 'admin.skills.*'],
        ['Media', 'image', 'admin.media', 'admin.media'],
        ['Newsletter', 'people', 'admin.subscribers.index', 'admin.subscribers.*'],
        ['Settings', 'gear', 'admin.settings.index', 'admin.settings.*'],
    ];
@endphp
<body class="fresh">
<a class="ash-skip" href="#content">Skip to the content</a>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
    <defs>
        <linearGradient id="ash-gold" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffe3b0"/><stop offset="1" stop-color="#c98a3c"/></linearGradient>
        <linearGradient id="ash-silk" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#c98234" stop-opacity=".1"/><stop offset=".5" stop-color="#f3b765" stop-opacity=".9"/><stop offset="1" stop-color="#c98234" stop-opacity=".25"/></linearGradient>
    </defs>
</svg>
<div class="admin">

    {{-- ── SIDE MENU ── --}}
    <aside class="sidebar" id="sidebar" aria-label="Admin menu">
        <svg class="ash-silk" viewBox="0 0 265 520" preserveAspectRatio="none" aria-hidden="true">
            @for ($i = 0; $i < 26; $i++)
                <path d="M-5 {{ 215 + $i * 8 }} C {{ 60 + $i * 2 }} {{ 250 + $i * 6 }} {{ 95 - $i }} {{ 330 - $i * 3 }} {{ 150 + $i * 1.5 }} {{ 250 - $i * 2 }} S {{ 222 + $i }} {{ 95 + $i * 5 }} 272 {{ 8 + $i * 11 }}" opacity="{{ round(.12 + .4 * abs(sin($i * 1.3)), 2) }}"/>
            @endfor
        </svg>
        <button type="button" class="ash-x" data-nav-close aria-label="Close the menu"><x-ai n="close"/></button>

        <div class="ash-brand">
            <span class="ash-mark" role="img" aria-label="Logo"></span>
            <b>Ahsan Nawaz</b>
            <small>Laravel CRM &amp; SaaS Developer</small>
            <i>Admin</i>
        </div>

        <div class="ash-me">
            <span class="ash-photo"><img src="{{ asset('images/brand/avatar.webp') }}" width="216" height="216" alt=""></span>
            <div>
                <b>Ahsan Nawaz</b>
                <em>Admin</em>
                <small>Portfolio Owner</small>
            </div>
        </div>
        <span class="ash-line" aria-hidden="true"></span>

        <nav class="ash-nav">
            @foreach ($menu as [$name, $icon, $route, $match])
                <a href="{{ route($route) }}" class="nav-item {{ request()->routeIs($match) ? 'active' : '' }}" @if (request()->routeIs($match)) aria-current="page" @endif>
                    <x-ai :n="$icon" gold/> <span>{{ $name }}</span>
                    @if ($route === 'admin.messages.index')
                        <span class="ash-count" data-part="count">@if ($unread)<b>{{ $unread }}</b>@endif</span>
                    @elseif ($route === 'admin.meetings.index' && $newCalls)
                        <span class="ash-count"><b>{{ $newCalls }}</b></span>
                    @endif
                </a>
            @endforeach
        </nav>

        <a href="{{ url('/') }}" target="_blank" rel="noopener" class="ash-site">View Website <x-ai n="out"/></a>
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit" class="ash-out"><x-ai n="exit"/> Logout</button>
        </form>

        <p class="ash-copy">© {{ date('Y') }} Ahsan Nawaz<br>All Rights Reserved.</p>
    </aside>
    <div class="ash-shade" data-nav-close></div>

    {{-- ── MAIN ── --}}
    <div class="main">
        <header class="ash-top">
            <svg class="ash-curl" viewBox="0 0 200 180" aria-hidden="true">
                @for ($i = 0; $i < 9; $i++)
                    <path d="M{{ 30 + $i * 6 }} -5 C {{ 50 + $i * 9 }} {{ 40 - $i * 2 }} {{ 175 - $i * 3 }} {{ 20 + $i * 3 }} {{ 180 - $i * 2 }} {{ 75 + $i * 2 }} S {{ 150 + $i * 2 }} {{ 130 + $i * 3 }} 205 {{ 120 + $i * 9 }}"/>
                @endfor
            </svg>

            <div class="ash-head">
                <button type="button" class="ash-burger" id="nav-open" aria-controls="sidebar" aria-expanded="false" aria-label="Open the menu"><x-ai n="menu"/></button>
                <div class="ash-title">
                    <p class="ash-kick">@yield('kick', 'Admin Panel')</p>
                    <h1>@yield('heading', 'Dashboard')</h1>
                    <p class="crumb">@yield('crumb', 'Overview')</p>
                </div>

                <details class="ash-pop ash-bell">
                    <summary aria-label="New messages"><x-ai n="bell"/><span data-part="bell">@if ($unread)<i></i>@endif</span></summary>
                    <div class="ash-drop" data-part="inbox">
                        <p>{{ $unread ? $unread.' unread '.Str::plural('message', $unread) : 'No unread messages' }}</p>
                        @foreach ($inbox as $mail)
                            <a href="{{ route('admin.messages.show', $mail) }}"><b>{{ $mail->name }}</b><small>{{ Str::limit(Str::squish($mail->message), 60) }}</small></a>
                        @endforeach
                        <a class="all" href="{{ route('admin.messages.index') }}">All messages</a>
                        <a class="all" href="{{ route('admin.settings.index') }}#alerts">Alerts on my phone</a>
                    </div>
                </details>

                <details class="ash-pop ash-user">
                    <summary>
                        <img src="{{ asset('images/brand/avatar.webp') }}" width="216" height="216" alt="">
                        <span><b>Ahsan Nawaz</b><small>Administrator</small></span>
                        <x-ai n="down"/>
                    </summary>
                    <div class="ash-drop">
                        <a href="{{ route('admin.settings.index') }}">Settings</a>
                        <a href="{{ url('/') }}" target="_blank" rel="noopener">View website</a>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button type="submit">Logout</button>
                        </form>
                    </div>
                </details>
            </div>

            <div class="ash-tools">
                @yield('tools')
                <div class="ash-find" role="search">
                    <x-ai n="search"/>
                    <input type="search" id="find" data-url="{{ route('admin.search') }}" placeholder="@yield('find', 'Search projects, articles, messages...')" aria-label="Search projects, articles and messages" autocomplete="off" role="combobox" aria-expanded="false" aria-controls="find-list">
                    <kbd>Ctrl K</kbd>
                    <div class="ash-drop" id="find-list" role="listbox" hidden></div>
                </div>
                <div class="ash-acts">
                    @section('actions')
                        <a href="{{ route('admin.projects.create') }}" class="btn btn-primary"><x-ai n="plus"/> Add Project</a>
                        <a href="{{ route('admin.posts.create') }}" class="btn btn-gold"><x-ai n="plus"/> Add Article</a>
                    @show
                </div>
            </div>
        </header>

        <main class="content" id="content">
            @yield('content')
        </main>
    </div>
</div>

{{-- ── Success popup — replaces the inline flash alert ── --}}
<div class="modal-backdrop" id="success-modal" style="--modal-accent:var(--green)" role="alertdialog" aria-modal="true" aria-labelledby="success-title" hidden>
    <div class="modal">
        <button type="button" class="modal-close" data-modal-dismiss aria-label="Close">✕</button>

        <div class="modal-ico">
            <svg class="modal-tick" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 12.5l5 5L20 6.5"/>
            </svg>
        </div>

        <h3 class="modal-title" id="success-title">Done!</h3>
        <p class="modal-text" id="success-text"></p>

        <div class="modal-actions">
            <button type="button" class="btn btn-primary" data-modal-dismiss>Got it</button>
        </div>

        <span class="modal-timer"></span>
    </div>
</div>

{{-- ── Error popup ── --}}
<div class="modal-backdrop" id="error-modal" style="--modal-accent:var(--red)" role="alertdialog" aria-modal="true" aria-labelledby="error-title" hidden>
    <div class="modal">
        <button type="button" class="modal-close" data-modal-dismiss aria-label="Close">✕</button>
        <div class="modal-ico">⚠</div>
        <h3 class="modal-title" id="error-title">Something went wrong</h3>
        <p class="modal-text" id="error-text"></p>
        <div class="modal-actions">
            <button type="button" class="btn btn-ghost" data-modal-dismiss>Close</button>
        </div>
    </div>
</div>

{{-- ── Confirm popup — replaces window.confirm() ── --}}
<div class="modal-backdrop" id="confirm-modal" style="--modal-accent:var(--red)" role="alertdialog" aria-modal="true" aria-labelledby="confirm-title" hidden>
    <div class="modal">
        <button type="button" class="modal-close" data-modal-dismiss aria-label="Close">✕</button>
        <div class="modal-ico"><x-ai n="trash"/></div>
        <h3 class="modal-title" id="confirm-title">Are you sure?</h3>
        <p class="modal-text" id="confirm-text"></p>
        <div class="modal-actions">
            <button type="button" class="btn btn-ghost" data-modal-dismiss>Cancel</button>
            <button type="button" class="btn btn-danger" id="confirm-ok">Yes, delete</button>
        </div>
    </div>
</div>

@if (session('success'))
    <template id="flash-success">{{ session('success') }}</template>
@endif
@if (session('error'))
    <template id="flash-error">{{ session('error') }}</template>
@endif

<script>
/* ═══════════════════════════════════════
   MODALS
═══════════════════════════════════════ */
const Modal = (() => {
    let lastFocus = null;
    let autoTimer = null;

    const open = (el) => {
        lastFocus = document.activeElement;
        el.hidden = false;
        // Next frame, so the transition has a start state to animate from.
        requestAnimationFrame(() => el.classList.add('open'));
        document.body.style.overflow = 'hidden';
        const focusable = el.querySelector('.btn');
        if (focusable) setTimeout(() => focusable.focus(), 120);
    };

    const close = (el) => {
        clearTimeout(autoTimer);
        el.classList.remove('open');
        document.body.style.overflow = '';
        setTimeout(() => { el.hidden = true; }, 260);
        if (lastFocus) lastFocus.focus();
    };

    const closeAll = () => document.querySelectorAll('.modal-backdrop.open').forEach(close);

    // Dismiss buttons, backdrop clicks and Escape all close.
    document.addEventListener('click', (e) => {
        if (e.target.closest('[data-modal-dismiss]')) {
            const back = e.target.closest('.modal-backdrop');
            if (back) close(back);
        } else if (e.target.classList.contains('modal-backdrop')) {
            close(e.target);
        }
    });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeAll(); });

    return {
        success(message) {
            const el = document.getElementById('success-modal');
            document.getElementById('success-text').textContent = message;
            // Restart the timer bar animation each time.
            const timer = el.querySelector('.modal-timer');
            timer.style.animation = 'none';
            void timer.offsetWidth;
            timer.style.animation = '';
            open(el);
            autoTimer = setTimeout(() => close(el), 3200);
        },
        error(message) {
            const el = document.getElementById('error-modal');
            document.getElementById('error-text').textContent = message;
            open(el);
        },
        confirm(message, onConfirm, yes = 'Yes, delete') {
            const el = document.getElementById('confirm-modal');
            // Names in the question come from visitors, so only <b> stays a tag.
            const text = document.getElementById('confirm-text');
            text.textContent = message;
            text.innerHTML = text.innerHTML.replace(/&lt;(\/?)b&gt;/g, '<$1b>');
            const ok = document.getElementById('confirm-ok');
            // Replace the node to drop any listener from a previous call.
            const fresh = ok.cloneNode(true);
            fresh.textContent = yes;
            ok.parentNode.replaceChild(fresh, ok);
            fresh.addEventListener('click', () => { close(el); onConfirm(); });
            open(el);
        },
    };
})();

/* Show flashed messages as popups instead of inline alerts.
   A <template>'s children live in an inert .content fragment, so read through
   that — its own textContent is empty, and innerHTML would leak entities. */
const readTpl = (el) => (el.content ? el.content.textContent : el.textContent).trim();

const flashOk = document.getElementById('flash-success');
if (flashOk) Modal.success(readTpl(flashOk));
const flashErr = document.getElementById('flash-error');
if (flashErr) Modal.error(readTpl(flashErr));

/* ═══════════════════════════════════════
   ACTIVE / INACTIVE TOGGLE
   Listens on the page, so rows that the dashboard loads again work too.
═══════════════════════════════════════ */
const flip = async (el) => {
    el.classList.add('busy');
    try {
        const r = await fetch(el.dataset.toggleUrl, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
        });
        if (!r.ok) throw new Error(r.status);
        const on = (await r.json()).is_active;
        el.classList.toggle('on', on);
        el.setAttribute('aria-checked', on);
        document.dispatchEvent(new Event('admin:changed'));
    } catch (e) {
        Modal.error('Could not update the status. Please reload and try again.');
    }
    el.classList.remove('busy');
};
document.querySelectorAll('[data-toggle-url]').forEach((el) => { el.setAttribute('role', 'switch'); el.setAttribute('aria-checked', el.classList.contains('on')); if (el.tagName !== 'BUTTON') el.tabIndex = 0; });
document.addEventListener('click', (e) => { const el = e.target.closest('[data-toggle-url]'); if (el) flip(el); });
document.addEventListener('keydown', (e) => {
    if ((e.key === ' ' || e.key === 'Enter') && e.target.matches?.('[data-toggle-url]:not(button)')) { e.preventDefault(); flip(e.target); }
});

/* ═══════════════════════════════════════
   CONFIRM BEFORE DESTRUCTIVE SUBMITS
═══════════════════════════════════════ */
document.addEventListener('submit', (e) => {
    const form = e.target;
    if (!form.matches('form[data-confirm]') || form.dataset.confirmed === 'yes') return;
    e.preventDefault();
    Modal.confirm(form.dataset.confirm, () => {
        form.dataset.confirmed = 'yes';
        form.submit();
    }, form.dataset.yes);
});

/* ═══════════════════════════════════════
   BULK SELECT
═══════════════════════════════════════ */
(function () {
    const bar = document.getElementById('bulk-bar');
    if (!bar) return;

    const boxes = Array.from(document.querySelectorAll('.row-check'));
    const groupChecks = Array.from(document.querySelectorAll('.check-group'));
    const countEl = document.getElementById('bulk-count');
    const form = document.getElementById('bulk-form');
    const noun = bar.dataset.noun || 'item';

    const selected = () => boxes.filter(b => b.checked);
    const inGroup = (g) => boxes.filter(b => b.dataset.group === g);

    const sync = () => {
        const n = selected().length;
        bar.classList.toggle('open', n > 0);
        if (countEl) countEl.innerHTML = '<b>' + n + '</b> ' + noun + (n === 1 ? '' : 's') + ' selected';
        boxes.forEach(b => b.closest('tr')?.classList.toggle('is-selected', b.checked));

        // Each group header reflects its own rows (checked / indeterminate / empty).
        groupChecks.forEach(gc => {
            const mine = inGroup(gc.dataset.group);
            const hit = mine.filter(b => b.checked).length;
            gc.checked = hit > 0 && hit === mine.length;
            gc.indeterminate = hit > 0 && hit < mine.length;
        });
    };

    boxes.forEach(b => b.addEventListener('change', sync));

    groupChecks.forEach(gc => {
        gc.addEventListener('change', () => {
            inGroup(gc.dataset.group).forEach(b => { b.checked = gc.checked; });
            sync();
        });
    });

    const clearBtn = document.getElementById('bulk-clear');
    if (clearBtn) {
        clearBtn.addEventListener('click', () => {
            boxes.forEach(b => { b.checked = false; });
            sync();
        });
    }

    const delBtn = document.getElementById('bulk-delete');
    if (delBtn && form) {
        delBtn.addEventListener('click', () => {
            const chosen = selected();
            if (!chosen.length) return;

            Modal.confirm(
                'Delete <b>' + chosen.length + '</b> ' + noun + (chosen.length === 1 ? '' : 's') +
                '? This cannot be undone.',
                () => {
                    // Rebuild the hidden inputs from the current selection.
                    form.querySelectorAll('input[name="ids[]"]').forEach(i => i.remove());
                    chosen.forEach(b => {
                        const hidden = document.createElement('input');
                        hidden.type = 'hidden';
                        hidden.name = 'ids[]';
                        hidden.value = b.value;
                        form.appendChild(hidden);
                    });
                    form.submit();
                }
            );
        });
    }

    sync();
})();
</script>
@js('js/admin.js')
@stack('scripts')
@js('js/select.js')
</body>
</html>

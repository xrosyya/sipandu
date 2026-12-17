@php
    $isAdminSidebar = ($mode ?? 'admin') === 'admin';
    $activeKey = $active ?? 'dashboard';
@endphp
<aside class="sidebar">
    <a class="sidebar-brand" href="{{ $isAdminSidebar ? route('admin.dashboard') : route('dashboard') }}" aria-label="{{ $isAdminSidebar ? 'SIPANDU Banjarnegara, dashboard admin' : 'SIPANDU Banjarnegara, dashboard' }}">
        <img class="sidebar-logo" src="{{ asset('images/logo-banjarnegara.png') }}" alt="Lambang Kabupaten Banjarnegara">
        <strong>SIPANDU</strong>
        <span>{{ $isAdminSidebar ? 'Admin Kominfo' : 'Banjarnegara' }}</span>
    </a>

    <nav class="sidebar-nav" aria-label="{{ $isAdminSidebar ? 'Navigasi admin' : 'Navigasi utama' }}">
        <span class="nav-indicator" aria-hidden="true"></span>
        @if ($isAdminSidebar)
            <a class="nav-link {{ $activeKey === 'dashboard' ? 'active' : '' }}" data-nav-key="dashboard" href="{{ route('admin.dashboard') }}" @if ($activeKey === 'dashboard') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4 3h7v8H4V3Zm9 0h7v5h-7V3ZM4 13h7v8H4v-8Zm9-3h7v11h-7V10Z"/></svg>
                <span>Dashboard</span>
            </a>
            <a class="nav-link {{ $activeKey === 'create' ? 'active' : '' }}" data-nav-key="create" href="{{ route('admin.applications.create') }}" @if ($activeKey === 'create') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 3a1 1 0 0 1 1 1v7h7a1 1 0 1 1 0 2h-7v7a1 1 0 1 1-2 0v-7H4a1 1 0 1 1 0-2h7V4a1 1 0 0 1 1-1Z"/></svg>
                <span>Catat Permintaan</span>
            </a>
            <a class="nav-link {{ $activeKey === 'applications' ? 'active' : '' }}" data-nav-key="applications" href="{{ route('applications.index') }}" @if ($activeKey === 'applications') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm3 4v2h8V7H8Zm0 4v2h8v-2H8Zm0 4v2h5v-2H8Z"/></svg>
                <span>Rekap Layanan</span>
            </a>
            <a class="nav-link {{ $activeKey === 'villages' ? 'active' : '' }}" data-nav-key="villages" href="{{ route('admin.villages.index') }}" @if ($activeKey === 'villages') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4 3h16v18H4V3Zm3 3v3h3V6H7Zm0 5v3h3v-3H7Zm0 5v2h3v-2H7Zm5-10v2h5V6h-5Zm0 5v2h5v-2h-5Zm0 5v2h5v-2h-5Z"/></svg>
                <span>Data Desa &amp; DNS</span>
            </a>
            <a class="nav-link {{ $activeKey === 'templates' ? 'active' : '' }}" data-nav-key="templates" href="{{ route('admin.templates.index') }}" @if ($activeKey === 'templates') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6 2h9l5 5v13a2 2 0 0 1-2 2H6a3 3 0 0 1-3-3V5a3 3 0 0 1 3-3Zm8 2v4h4l-4-4ZM8 12v2h8v-2H8Zm0 4v2h8v-2H8Z"/></svg>
                <span>Template Dokumen</span>
            </a>
            <a class="nav-link {{ $activeKey === 'reports' ? 'active' : '' }}" data-nav-key="reports" href="{{ route('admin.reports.index') }}" @if ($activeKey === 'reports') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4 19h17v2H2V3h2v16Zm3-2V9h3v8H7Zm5 0V5h3v12h-3Zm5 0v-6h3v6h-3Z"/></svg>
                <span>Laporan</span>
            </a>
        @else
            <a class="nav-link {{ $activeKey === 'dashboard' ? 'active' : '' }}" data-nav-key="dashboard" href="{{ route('dashboard') }}" @if ($activeKey === 'dashboard') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="m12 3 9 7.5h-2.25V20h-5.1v-5.3h-3.3V20h-5.1v-9.5H3L12 3Z"/></svg>
                <span>Dashboard</span>
            </a>
            <a class="nav-link {{ $activeKey === 'create' ? 'active' : '' }}" data-nav-key="create" href="{{ route('applications.create') }}" @if ($activeKey === 'create') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm3 4v2h8V7H8Zm0 4v2h4v-2H8Zm7.3 1.2-4.1 4.1-1.6-1.6-1.4 1.4 3 3 5.5-5.5-1.4-1.4Z"/></svg>
                <span>Ajukan Layanan</span>
            </a>
            <a class="nav-link {{ $activeKey === 'applications' ? 'active' : '' }}" data-nav-key="applications" href="{{ route('applications.index') }}" @if ($activeKey === 'applications') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M5 3h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Zm3 4v2h8V7H8Zm0 4v2h8v-2H8Zm0 4v2h5v-2H8Z"/></svg>
                <span>Riwayat Pengajuan</span>
            </a>
            <a class="nav-link {{ $activeKey === 'reports' ? 'active' : '' }}" data-nav-key="reports" href="{{ route('village.reports.index') }}" @if ($activeKey === 'reports') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M4 3h16v18H4V3Zm3 3v3h3V6H7Zm0 5v3h3v-3H7Zm0 5v2h3v-2H7Zm5-10v2h5V6h-5Zm0 5v2h5v-2h-5Zm0 5v2h5v-2h-5Z"/></svg>
                <span>Laporan</span>
            </a>
            <a class="nav-link {{ $activeKey === 'profile' ? 'active' : '' }}" data-nav-key="profile" href="{{ route('village.reports.index') }}#profil-desa" @if ($activeKey === 'profile') aria-current="page" @endif>
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 12a4.5 4.5 0 1 0 0-9 4.5 4.5 0 0 0 0 9Zm0 2c-4.5 0-8 2.2-8 5v2h16v-2c0-2.8-3.5-5-8-5Z"/></svg>
                <span>Profil Desa</span>
            </a>
        @endif
        <span class="nav-spacer"></span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="nav-link logout" type="submit">
                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M10 3H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h6v-2H4V5h6V3Zm7.6 4.6L16.2 9l2 2H9v2h9.2l-2 2 1.4 1.4L22 12l-4.4-4.4Z"/></svg>
                <span>Logout</span>
            </button>
        </form>
    </nav>

    <script>
        (function () {
            if (window.__sipanduSidebarReady) return;
            window.__sipanduSidebarReady = true;

            var STORAGE_KEY = 'sipandu_prev_nav_key';
            var nav = document.querySelector('.sidebar-nav');
            var indicator = nav ? nav.querySelector('.nav-indicator') : null;
            if (!nav || !indicator) return;

            var navLinks = Array.prototype.slice.call(nav.querySelectorAll('a.nav-link[data-nav-key]'));
            var currentController = null;
            var pageAbortController = new AbortController();
            window.__sipanduPageSignal = pageAbortController.signal;

            function getActiveLink() {
                return nav.querySelector('a.nav-link.active') || navLinks[0] || null;
            }

            function positionIndicator(target, instant) {
                if (!target) {
                    indicator.classList.remove('is-visible');
                    return;
                }

                if (instant) {
                    indicator.classList.add('is-instant');
                } else {
                    indicator.classList.remove('is-instant');
                }

                indicator.style.width = target.offsetWidth + 'px';
                indicator.style.height = target.offsetHeight + 'px';
                indicator.style.transform = 'translate3d(' + target.offsetLeft + 'px, ' + target.offsetTop + 'px, 0)';
                indicator.classList.add('is-visible');

                if (instant) {
                    void indicator.offsetWidth;
                    indicator.classList.remove('is-instant');
                }
            }

            function setActiveLink(target, animate) {
                navLinks.forEach(function (link) {
                    var isTarget = link === target;
                    link.classList.toggle('active', isTarget);
                    if (isTarget) {
                        link.setAttribute('aria-current', 'page');
                    } else {
                        link.removeAttribute('aria-current');
                    }
                });

                positionIndicator(target, !animate);

                if (target && window.innerWidth <= 760) {
                    target.scrollIntoView({ behavior: animate ? 'smooth' : 'auto', inline: 'nearest', block: 'nearest' });
                }
            }

            function findLinkForUrl(href) {
                var targetUrl;
                try {
                    targetUrl = new URL(href, window.location.origin);
                } catch (e) {
                    return null;
                }

                if (targetUrl.hash === '#profil-desa') {
                    var profileLink = nav.querySelector('a.nav-link[data-nav-key="profile"]');
                    if (profileLink) return profileLink;
                }

                var exact = navLinks.find(function (link) {
                    var linkUrl = new URL(link.href, window.location.origin);
                    return linkUrl.pathname === targetUrl.pathname && !linkUrl.hash;
                });
                if (exact) return exact;

                if (targetUrl.pathname.indexOf('/pengajuan') === 0) {
                    return nav.querySelector('a.nav-link[data-nav-key="applications"]');
                }

                return null;
            }

            function saveCurrentNavKey() {
                var active = getActiveLink();
                if (!active) return;
                try {
                    sessionStorage.setItem(STORAGE_KEY, active.getAttribute('data-nav-key') || '');
                } catch (e) {}
            }

            // Initialize indicator synchronously before first paint.
            nav.classList.add('has-indicator');
            var initialActive = getActiveLink();
            var prevKey = '';
            try {
                prevKey = sessionStorage.getItem(STORAGE_KEY) || '';
                sessionStorage.removeItem(STORAGE_KEY);
            } catch (e) {}

            var prevLink = prevKey ? nav.querySelector('a.nav-link[data-nav-key="' + prevKey + '"]') : null;
            if (prevLink && initialActive && prevLink !== initialActive) {
                positionIndicator(prevLink, true);
                requestAnimationFrame(function () {
                    requestAnimationFrame(function () {
                        positionIndicator(initialActive, false);
                    });
                });
            } else {
                positionIndicator(initialActive, true);
            }

            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(function () {
                    positionIndicator(getActiveLink(), true);
                });
            }

            if (typeof ResizeObserver !== 'undefined') {
                var resizeObserver = new ResizeObserver(function () {
                    positionIndicator(getActiveLink(), true);
                });
                resizeObserver.observe(nav);
            } else {
                window.addEventListener('resize', function () {
                    positionIndicator(getActiveLink(), true);
                });
            }

            window.addEventListener('pagehide', saveCurrentNavKey);

            function syncHeadStyles(doc) {
                var oldStyles = Array.prototype.slice.call(document.head.querySelectorAll('style[data-page-style]'));
                var newStyles = Array.prototype.slice.call(doc.head.querySelectorAll('style[data-page-style]'));
                newStyles.forEach(function (styleNode) {
                    document.head.appendChild(document.importNode(styleNode, true));
                });
                oldStyles.forEach(function (styleNode) {
                    styleNode.remove();
                });
            }

            function swapOverlays(doc) {
                Array.prototype.slice.call(document.body.querySelectorAll('[data-page-overlay]')).forEach(function (node) {
                    node.remove();
                });
                Array.prototype.slice.call(doc.body.querySelectorAll('[data-page-overlay]')).forEach(function (node) {
                    document.body.appendChild(document.importNode(node, true));
                });
            }

            function runPageScripts(doc) {
                pageAbortController.abort();
                pageAbortController = new AbortController();
                window.__sipanduPageSignal = pageAbortController.signal;

                Array.prototype.slice.call(document.body.querySelectorAll('script[data-page-script]')).forEach(function (oldScript) {
                    oldScript.remove();
                });

                Array.prototype.slice.call(doc.body.querySelectorAll('script[data-page-script]')).forEach(function (newScript) {
                    var executable = document.createElement('script');
                    executable.setAttribute('data-page-script', '');
                    executable.textContent = newScript.textContent;
                    document.body.appendChild(executable);
                });
            }

            function scrollToTarget(url) {
                var parsed = new URL(url, window.location.origin);
                if (parsed.hash) {
                    var targetEl = document.getElementById(parsed.hash.slice(1));
                    if (targetEl) {
                        targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                        return;
                    }
                }
                window.scrollTo({ top: 0, behavior: 'auto' });
            }

            function navigateTo(url, targetLink, pushHistory) {
                if (currentController) {
                    currentController.abort();
                }
                currentController = new AbortController();

                if (targetLink) {
                    setActiveLink(targetLink, true);
                }

                fetch(url, {
                    credentials: 'same-origin',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    },
                    signal: currentController.signal
                }).then(function (response) {
                    var contentType = response.headers.get('content-type') || '';
                    if (!response.ok || contentType.indexOf('text/html') === -1) {
                        throw new Error('non-html-response');
                    }
                    return response.text().then(function (html) {
                        return { html: html, finalUrl: response.url || url };
                    });
                }).then(function (result) {
                    var parser = new DOMParser();
                    var doc = parser.parseFromString(result.html, 'text/html');
                    var nextWorkspace = doc.querySelector('main.workspace');
                    var currentWorkspace = document.querySelector('main.workspace');
                    var nextSidebar = doc.querySelector('aside.sidebar');

                    if (!nextWorkspace || !currentWorkspace || !nextSidebar) {
                        window.location.href = result.finalUrl;
                        return;
                    }

                    var nextShell = doc.querySelector('.app-shell');
                    var currentShell = document.querySelector('.app-shell');
                    if (currentShell && nextShell) {
                        if (nextShell.id) {
                            currentShell.id = nextShell.id;
                        } else {
                            currentShell.removeAttribute('id');
                        }
                    }

                    syncHeadStyles(doc);
                    document.title = doc.title || document.title;

                    var importedWorkspace = document.importNode(nextWorkspace, true);
                    importedWorkspace.classList.add('is-entering');
                    currentWorkspace.replaceWith(importedWorkspace);
                    importedWorkspace.addEventListener('animationend', function () {
                        importedWorkspace.classList.remove('is-entering');
                    }, { once: true });

                    swapOverlays(doc);
                    runPageScripts(doc);

                    if (pushHistory) {
                        history.pushState({ sipanduPjax: true, url: result.finalUrl }, '', result.finalUrl);
                    }

                    var matchedLink = targetLink || findLinkForUrl(result.finalUrl);
                    if (matchedLink && matchedLink !== targetLink) {
                        setActiveLink(matchedLink, true);
                    }

                    scrollToTarget(url);
                }).catch(function (error) {
                    if (error && error.name === 'AbortError') return;
                    saveCurrentNavKey();
                    window.location.href = url;
                });
            }

            nav.addEventListener('click', function (event) {
                if (event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                    return;
                }

                var link = event.target.closest('a.nav-link[data-nav-key]');
                if (!link || link.target === '_blank' || link.hasAttribute('download')) {
                    return;
                }

                var targetUrl = new URL(link.href, window.location.origin);
                if (targetUrl.origin !== window.location.origin) {
                    return;
                }

                event.preventDefault();

                if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search) {
                    setActiveLink(link, true);
                    if (targetUrl.hash) {
                        history.replaceState({ sipanduPjax: true, url: targetUrl.href }, '', targetUrl.href);
                        scrollToTarget(targetUrl.href);
                    }
                    return;
                }

                navigateTo(link.href, link, true);
            });

            window.addEventListener('popstate', function () {
                var matched = findLinkForUrl(window.location.href);
                navigateTo(window.location.href, matched, false);
            });
        })();
    </script>
</aside>

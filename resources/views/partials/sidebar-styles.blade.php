<style data-sidebar-style>
    :root {
        color-scheme: light;
        font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        color: #142c52;
        background: #eaf1ff;
        font-synthesis: none;
        text-rendering: optimizeLegibility;
        -webkit-font-smoothing: antialiased;
    }

    html {
        scrollbar-gutter: stable;
    }

    * { box-sizing: border-box; }

    body {
        min-width: 320px;
        min-height: 100vh;
        margin: 0;
        background: #edf3ff;
    }

    a { color: inherit; text-decoration: none; }
    button { font: inherit; }

    .app-shell {
        display: grid;
        grid-template-columns: 220px minmax(0, 1fr);
        min-height: 100vh;
        background:
            radial-gradient(ellipse at 87% 1%, rgba(255,255,255,.9), transparent 36%),
            linear-gradient(135deg, #f8faff 0%, #edf3ff 52%, #e8f0ff 100%);
    }

    .sidebar {
        position: sticky;
        top: 0;
        align-self: start;
        height: 100vh;
        overflow-y: auto;
        display: flex;
        flex-direction: column;
        min-height: 100vh;
        padding: 24px 16px;
        color: #fff;
        background: linear-gradient(180deg, #163d74, #102d56 76%, #173c70);
        box-shadow: 7px 0 24px rgba(29, 66, 122, .12);
    }

    .sidebar-brand {
        display: grid;
        justify-items: center;
        gap: 7px;
        padding: 0 4px 27px;
        text-align: center;
    }

    .sidebar-brand .sidebar-logo {
        display: block;
        width: 53px;
        height: 62px;
        object-fit: contain;
    }

    .sidebar-brand strong {
        font-size: 19px;
        line-height: 1.1;
        letter-spacing: -.035em;
    }

    .sidebar-brand span {
        margin-top: -5px;
        color: #b7ccef;
        font-size: 11px;
        line-height: 1.3;
    }

    .sidebar-nav {
        position: relative;
        display: grid;
        gap: 7px;
    }

    .nav-indicator {
        position: absolute;
        top: 0;
        left: 0;
        width: 0;
        height: 0;
        border: 1px solid rgba(107, 160, 255, .42);
        border-radius: 10px;
        background: linear-gradient(105deg, #286bd7, #1d59bd);
        box-shadow: 0 6px 14px rgba(6, 25, 59, .18);
        pointer-events: none;
        opacity: 0;
        z-index: 0;
        will-change: transform, width, height;
        transition:
            transform .34s cubic-bezier(.22, 1, .36, 1),
            width .34s cubic-bezier(.22, 1, .36, 1),
            height .34s cubic-bezier(.22, 1, .36, 1),
            opacity .16s ease;
    }

    .nav-indicator.is-visible {
        opacity: 1;
    }

    .nav-indicator.is-instant {
        transition: none !important;
    }

    .nav-link {
        position: relative;
        z-index: 1;
        display: flex;
        min-height: 43px;
        align-items: center;
        gap: 12px;
        padding: 0 12px;
        border: 1px solid transparent;
        border-radius: 10px;
        color: #e7efff;
        font-size: 13px;
        font-weight: 580;
        line-height: 1.25;
        white-space: nowrap;
        transition: color .2s ease, background .16s ease;
    }

    .nav-link:not(.active):hover {
        background: rgba(255, 255, 255, .1);
        color: #fff;
    }

    .nav-link.active {
        color: #fff;
    }

    .sidebar-nav:not(.has-indicator) .nav-link.active {
        border-color: rgba(107, 160, 255, .42);
        background: linear-gradient(105deg, #286bd7, #1d59bd);
        box-shadow: 0 6px 14px rgba(6, 25, 59, .18);
    }

    .nav-link svg {
        width: 17px;
        height: 17px;
        flex: 0 0 auto;
    }

    .nav-spacer {
        flex: 1;
        min-height: 34px;
    }

    .nav-link.logout {
        color: #d7e5ff;
    }

    .sidebar-nav form {
        margin: 0;
        position: relative;
        z-index: 1;
    }

    button.nav-link.logout {
        width: 100%;
        border: 1px solid transparent;
        background: transparent;
        text-align: left;
        cursor: pointer;
        font: inherit;
    }

    @keyframes sipanduWorkspaceFade {
        from { opacity: .65; }
        to { opacity: 1; }
    }

    .workspace.is-entering {
        animation: sipanduWorkspaceFade .2s cubic-bezier(.22, 1, .36, 1) both;
    }

    @media (max-width: 1080px) and (min-width: 761px) {
        .app-shell {
            grid-template-columns: 188px minmax(0, 1fr);
        }

        .sidebar {
            padding-right: 12px;
            padding-left: 12px;
        }
    }

    @media (max-width: 760px) {
        .app-shell {
            grid-template-columns: minmax(0, 1fr);
        }

        .sidebar {
            position: static;
            height: auto;
            min-height: 0;
            overflow: visible;
            padding: 11px 14px 10px;
        }

        .sidebar-brand {
            display: flex;
            justify-content: flex-start;
            gap: 9px;
            padding: 0 2px 11px;
            text-align: left;
        }

        .sidebar-brand .sidebar-logo {
            width: 34px;
            height: 40px;
        }

        .sidebar-brand strong {
            font-size: 17px;
        }

        .sidebar-brand span {
            display: none;
        }

        .sidebar-nav {
            display: flex;
            gap: 6px;
            overflow-x: auto;
            padding-bottom: 2px;
            scrollbar-width: none;
        }

        .sidebar-nav::-webkit-scrollbar {
            display: none;
        }

        .nav-link {
            min-height: 38px;
            flex: 0 0 auto;
            gap: 7px;
            padding: 0 10px;
            font-size: 11px;
        }

        .nav-link svg {
            width: 15px;
            height: 15px;
        }

        .nav-spacer {
            display: none;
        }
    }

    @media (max-width: 420px) {
        .nav-link {
            padding: 0 8px;
        }

        .nav-link svg {
            display: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .nav-indicator,
        .workspace.is-entering {
            transition-duration: .01ms !important;
            animation-duration: .01ms !important;
        }
    }
</style>

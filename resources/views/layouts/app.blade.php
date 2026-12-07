<?php declare(strict_types=1); ?>
<!doctype html>
<html lang="pt-BR" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Painel') · Sistema Bancário</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script>
        (() => {
            const theme = localStorage.getItem('sistema-bancario-theme');
            if (theme === 'dark') document.documentElement.dataset.theme = 'dark';
        })();
    </script>
</head>
<body>
<div class="app-shell">
    <aside class="sidebar" aria-label="Navegação principal">
        <a class="brand" href="{{ route('painel') }}" aria-label="Sistema Bancário — início">
            <span class="brand-mark" aria-hidden="true">SB</span>
            <span class="brand-name">Sistema<br>Bancário</span>
        </a>
        <p class="sidebar-caption">AMBIENTE DE DEMONSTRAÇÃO</p>
        <nav class="primary-nav">
            <a href="{{ route('painel') }}" @class(['nav-link', 'is-active' => request()->routeIs('painel')])>
                <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1"/><rect x="13.5" y="3.5" width="7" height="7" rx="1"/><rect x="3.5" y="13.5" width="7" height="7" rx="1"/><rect x="13.5" y="13.5" width="7" height="7" rx="1"/></svg>
                <span>Visão geral</span>
            </a>
            <a href="{{ route('extrato') }}" @class(['nav-link', 'is-active' => request()->routeIs('extrato')])>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4.5h14v15H5z"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
                <span>Extrato</span>
            </a>
            <a href="{{ route('operacoes.deposito.form') }}" @class(['nav-link', 'is-active' => request()->routeIs('operacoes.deposito*')])>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 19V5m-6 6 6-6 6 6"/><path d="M4 20h16"/></svg>
                <span>Depósito</span>
            </a>
            <a href="{{ route('operacoes.saque.form') }}" @class(['nav-link', 'is-active' => request()->routeIs('operacoes.saque*')])>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14m6-6-6 6-6-6"/><path d="M4 4h16"/></svg>
                <span>Saque</span>
            </a>
            <a href="{{ route('operacoes.transferencia.form') }}" @class(['nav-link', 'is-active' => request()->routeIs('operacoes.transferencia*')])>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h15m-4-4 4 4-4 4M20 16H5m4-4-4 4 4 4"/></svg>
                <span>Transferência</span>
            </a>
            <a href="{{ route('cadastros') }}" @class(['nav-link', 'is-active' => request()->routeIs('cadastros')])>
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M3.5 20v-1.5a5.5 5.5 0 0 1 11 0V20M17 8h4m-2-2v4"/></svg>
                <span>Cadastros</span>
            </a>
        </nav>
        <div class="sidebar-bottom">
            <span class="demo-indicator"><span></span> Dados sintéticos</span>
        </div>
    </aside>
    <main class="main-content">
        <header class="topbar">
            <div class="breadcrumb"><span>Demo bancária</span><span aria-hidden="true">/</span><strong>@yield('section', 'Painel')</strong></div>
            <div class="topbar-actions">
                <button class="theme-toggle topbar-theme" type="button" data-theme-toggle aria-pressed="false">
                    <svg class="theme-icon" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2.5v2m0 15v2m9.5-9.5h-2m-15 0h-2m16.2-6.7-1.4 1.4M6.7 17.3l-1.4 1.4m13.4 0-1.4-1.4M6.7 6.7 5.3 5.3"/></svg>
                    <span data-theme-label>Tema escuro</span>
                </button>
                <span class="topbar-chip"><span></span> Somente demonstração</span>
            </div>
        </header>
        @if (session('sucesso'))
            <div class="flash flash-success" role="status">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                <span>{{ session('sucesso') }}</span>
            </div>
        @endif
        @if ($errors->has('operacao'))
            <div class="flash flash-error" role="alert">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 8v5m0 3h.01"/><path d="M10 3.8 2.8 17a2 2 0 0 0 1.8 3h14.8a2 2 0 0 0 1.8-3L14 3.8a2.3 2.3 0 0 0-4 0Z"/></svg>
                <span>{{ $errors->first('operacao') }}</span>
            </div>
        @endif
        @yield('content')
        <footer class="page-footer">
            <span>Sistema Bancário <span aria-hidden="true">·</span> projeto de portfólio</span>
            <span>Não processa dinheiro real nem dados pessoais verdadeiros.</span>
        </footer>
    </main>
</div>
<script>
    const themeButton = document.querySelector('[data-theme-toggle]');
    const themeLabel = document.querySelector('[data-theme-label]');
    const updateThemeButton = () => {
        const dark = document.documentElement.dataset.theme === 'dark';
        themeButton.setAttribute('aria-pressed', String(dark));
        themeLabel.textContent = dark ? 'Tema claro' : 'Tema escuro';
    };
    updateThemeButton();
    themeButton.addEventListener('click', () => {
        const dark = document.documentElement.dataset.theme !== 'dark';
        document.documentElement.dataset.theme = dark ? 'dark' : 'light';
        localStorage.setItem('sistema-bancario-theme', dark ? 'dark' : 'light');
        updateThemeButton();
    });
</script>
</body>
</html>

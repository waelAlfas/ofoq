<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'لوحة التحكم') | أفق</title>
    <style>
        :root {
            --bg: #f8fafc;
            --surface: #ffffff;
            --surface-2: #f1f5f9;
            --text: #0f172a;
            --muted: #64748b;
            --border: #e2e8f0;
            --accent: #ea580c;
            --accent-hover: #c2410c;
            --accent-soft: #fff7ed;
            --ok-bg: #dcfce7;
            --ok-text: #166534;
            --warn-bg: #fef3c7;
            --warn-text: #92400e;
            --danger-bg: #fee2e2;
            --danger-text: #991b1b;
            --radius: 14px;
            --shadow: 0 1px 2px rgba(15, 23, 42, 0.04), 0 8px 24px rgba(15, 23, 42, 0.04);
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg);
            color: var(--text);
            font-family: "IBM Plex Sans Arabic", "Tajawal", system-ui, -apple-system, sans-serif;
            display: grid;
            grid-template-columns: 260px 1fr;
            line-height: 1.55;
        }

        .sidebar {
            background: var(--surface);
            border-inline-end: 1px solid var(--border);
            padding: 1.5rem 1rem;
            display: flex;
            flex-direction: column;
            gap: 0.45rem;
            position: sticky;
            top: 0;
            height: 100vh;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.25rem 0.65rem 1.2rem;
            margin-bottom: 0.5rem;
            border-bottom: 1px solid var(--border);
            text-decoration: none;
            color: var(--text);
        }

        .brand-logo {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: #0f172a;
            border: 1px solid var(--border);
            overflow: hidden;
            display: grid;
            place-items: center;
            flex-shrink: 0;
        }

        .brand-logo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 35%;
            display: block;
        }

        .brand-info h2 {
            margin: 0;
            font-size: 1.05rem;
            font-weight: 800;
            line-height: 1.2;
        }

        .brand-info span {
            font-size: 0.78rem;
            color: var(--muted);
            font-weight: 600;
        }

        .sidebar-section {
            display: grid;
            gap: 0.25rem;
            margin-top: 0.5rem;
        }

        .section-label {
            padding: 0.25rem 0.75rem;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--muted);
        }

        .sidebar-nav {
            display: grid;
            gap: 0.25rem;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            padding: 0.7rem 0.85rem;
            border-radius: 10px;
            color: var(--muted);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.94rem;
            transition: background 0.15s ease, color 0.15s ease;
        }

        .nav-link:hover {
            background: var(--surface-2);
            color: var(--text);
        }

        .nav-link.active {
            background: var(--accent-soft);
            color: var(--accent);
        }

        .nav-link[aria-disabled="true"] {
            opacity: 0.6;
            pointer-events: none;
        }

        .nav-icon {
            width: 1.2rem;
            text-align: center;
            font-size: 0.95rem;
            flex-shrink: 0;
        }

        .coming-soon {
            margin-inline-start: auto;
            font-size: 0.7rem;
            padding: 0.12rem 0.45rem;
            border-radius: 999px;
            background: var(--surface-2);
            color: var(--muted);
            font-weight: 700;
        }

        .sidebar-footer {
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid var(--border);
            display: grid;
            gap: 0.5rem;
        }

        .main {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .topbar {
            min-height: 78px;
            padding: 0.9rem 2rem;
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border);
            display: grid;
            grid-template-columns: 1fr auto 1fr;
            align-items: center;
            gap: 1rem;
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .topbar-title {
            margin: 0;
            font-size: 1.18rem;
            font-weight: 800;
            color: var(--text);
            justify-self: start;
        }

        .topbar-center {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.65rem;
            flex-wrap: wrap;
        }

        .topbar-end {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 0.6rem;
            justify-self: end;
        }

        .avatar {
            width: 52px;
            height: 52px;
            border-radius: 999px;
            overflow: hidden;
            border: 2px solid var(--border);
            background: var(--surface);
            color: var(--accent);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1.15rem;
            flex-shrink: 0;
            text-decoration: none;
            transition: border-color 0.15s ease, transform 0.15s ease;
        }

        .avatar:hover {
            border-color: var(--accent);
            transform: translateY(-1px);
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 20%;
            display: block;
        }

        .content {
            padding: 2rem;
            max-width: 1240px;
            width: 100%;
            display: grid;
            gap: 1.5rem;
        }

        .suspension-banner {
            border-radius: var(--radius);
            border: 1px solid #fcd34d;
            background: var(--warn-bg);
            color: var(--warn-text);
            padding: 0.95rem 1.2rem;
            font-weight: 700;
            font-size: 0.93rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
        }

        .quick-actions {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            flex-wrap: wrap;
        }

        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 1.35rem;
            box-shadow: var(--shadow);
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 1rem;
        }

        .stat-label { color: var(--muted); font-size: 0.88rem; font-weight: 600; }
        .stat-value { font-size: 1.9rem; font-weight: 800; margin-top: 0.25rem; color: var(--text); }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.58rem 1rem;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text);
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            font-family: inherit;
            cursor: pointer;
            transition: background 0.15s ease, border-color 0.15s ease;
        }

        .btn:hover { background: var(--surface-2); border-color: #cbd5e1; }

        .btn-primary {
            background: var(--accent);
            border-color: var(--accent);
            color: #ffffff;
        }

        .btn-primary:hover { background: var(--accent-hover); border-color: var(--accent-hover); }

        .btn-danger {
            background: var(--danger-bg);
            border-color: #fecaca;
            color: var(--danger-text);
        }

        .btn:disabled,
        .btn[aria-disabled="true"],
        .is-suspended-disabled {
            opacity: 0.48 !important;
            cursor: not-allowed !important;
            pointer-events: none !important;
            filter: grayscale(0.35);
        }

        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.92rem; }
        th, td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid var(--border);
            text-align: right;
            vertical-align: middle;
        }
        th {
            color: var(--muted);
            font-weight: 700;
            font-size: 0.84rem;
            background: var(--surface-2);
        }
        tbody tr:last-child td { border-bottom: 0; }

        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.22rem 0.65rem;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
        }
        .badge-ok { background: var(--ok-bg); color: var(--ok-text); }
        .badge-warn { background: var(--warn-bg); color: var(--warn-text); }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 1rem;
        }

        .field { display: grid; gap: 0.4rem; }
        .field label { font-size: 0.88rem; color: var(--text); font-weight: 600; }
        .field input, .field textarea, .field select {
            width: 100%;
            padding: 0.68rem 0.85rem;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: var(--bg);
            color: var(--text);
            font-family: inherit;
            font-size: 0.92rem;
        }
        .field input:focus, .field textarea:focus, .field select:focus {
            outline: none;
            border-color: var(--accent);
            background: var(--surface);
        }

        @media (max-width: 900px) {
            body { grid-template-columns: 1fr; }
            .sidebar {
                position: static;
                height: auto;
                border-inline-end: 0;
                border-bottom: 1px solid var(--border);
            }
            .topbar {
                grid-template-columns: auto 1fr auto;
                padding: 0.75rem 1.25rem;
            }
            .avatar {
                width: 46px;
                height: 46px;
            }
            .content { padding: 1.25rem; }
        }
    </style>
</head>
@php
    $currentUser = auth()->user();
    $isSuspended = (bool) ($currentUser?->isSuspended() ?? false);
    $isProfilePage = request()->routeIs('admin.profile.*');
@endphp
<body data-user-suspended="{{ $isSuspended ? '1' : '0' }}" data-profile-page="{{ $isProfilePage ? '1' : '0' }}">
    <aside class="sidebar">
        <a class="brand" href="{{ route('admin.dashboard') }}">
            <div class="brand-logo">
                <img src="{{ asset('images/ofoq-logo.png') }}" alt="شعار أفق OFOQ">
            </div>
            <div class="brand-info">
                <h2>OFOQ</h2>
                <span>لوحة الإدارة</span>
            </div>
        </a>

        <div class="sidebar-section">
            <span class="section-label">القائمة الرئيسية</span>

            <nav class="sidebar-nav">
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <span class="nav-icon">▦</span>
                    <span>الرئيسية</span>
                </a>

                <a href="{{ route('admin.services.index') }}"
                   class="nav-link {{ request()->routeIs('admin.services.*') ? 'active' : '' }}">
                    <span class="nav-icon">◈</span>
                    <span>الخدمات</span>
                </a>

                <a href="{{ route('admin.projects.index') }}"
                   class="nav-link {{ request()->routeIs('admin.projects.*') ? 'active' : '' }}">
                    <span class="nav-icon">▣</span>
                    <span>المشاريع</span>
                </a>

                <a href="#" class="nav-link" aria-disabled="true">
                    <span class="nav-icon">▤</span>
                    <span>المدونة</span>
                    <span class="coming-soon">لاحقاً</span>
                </a>

                <a href="#" class="nav-link" aria-disabled="true">
                    <span class="nav-icon">▧</span>
                    <span>الوسائط</span>
                </a>
            </nav>
        </div>

        @if($currentUser?->isSuperAdmin())
            <div class="sidebar-section">
                <span class="section-label">إدارة النظام</span>

                <nav class="sidebar-nav">
                    <a href="{{ route('admin.admins.index') }}"
                       class="nav-link {{ request()->routeIs('admin.admins.*') ? 'active' : '' }}">
                        <span class="nav-icon">♙</span>
                        <span>المسؤولون</span>
                    </a>
                </nav>
            </div>
        @endif

        <div class="sidebar-footer">
            <a href="{{ route('admin.profile.edit') }}"
               class="nav-link {{ $isProfilePage ? 'active' : '' }}">
                <span class="nav-icon">◎</span>
                <span>الملف الشخصي</span>
            </a>

            <a href="{{ config('app.frontend_url', 'http://localhost:4321') }}"
               target="_blank"
               rel="noopener noreferrer"
               class="nav-link">
                <span class="nav-icon">↗</span>
                <span>عرض الموقع</span>
            </a>
        </div>
    </aside>

    <div class="main">
        @php
            use Illuminate\Support\Facades\Storage;

            $user = $currentUser;
            $avatarRaw = $user?->avatar_url ?? $user?->avatar ?? $user?->photo_url ?? null;
            $avatarUrl = null;

            if (is_string($avatarRaw) && $avatarRaw !== '') {
                $avatarUrl = preg_match('#^https?://#i', $avatarRaw)
                    ? $avatarRaw
                    : Storage::disk('public')->url(ltrim($avatarRaw, '/'));
            }

            $initial = mb_strtoupper(mb_substr(trim((string) ($user?->name ?? 'م')), 0, 1));
        @endphp

        <header class="topbar">
            <h1 class="topbar-title">@yield('page_title', 'لوحة التحكم')</h1>

            <div class="topbar-center">
                @hasSection('topbar_actions')
                    @yield('topbar_actions')
                @else
                    <a href="{{ route('admin.projects.create') }}"
                       class="btn btn-primary {{ $isSuspended ? 'is-suspended-disabled' : '' }}"
                       data-create-action
                       @if($isSuspended) aria-disabled="true" tabindex="-1" @endif>+ مشروع جديد</a>
                    <a href="{{ route('admin.services.create') }}"
                       class="btn {{ $isSuspended ? 'is-suspended-disabled' : '' }}"
                       data-create-action
                       @if($isSuspended) aria-disabled="true" tabindex="-1" @endif>+ خدمة جديدة</a>
                @endif
            </div>

            <div class="topbar-end">
                <a href="{{ route('admin.profile.edit') }}"
                   class="avatar"
                   title="{{ $user?->name ?? 'الملف الشخصي' }}"
                   aria-label="الملف الشخصي">
                    @if($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="{{ $user?->name ?? 'المسؤول' }}">
                    @else
                        <span>{{ $initial }}</span>
                    @endif
                </a>
            </div>
        </header>

        <main class="content">
            @if($isSuspended)
                <div class="suspension-banner" role="alert">
                    <span>!</span>
                    <span>حسابك معلّق حالياً: أزرار الإضافة والتعديل والحذف معطّلة، ويمكنك فقط تعديل ملفك الشخصي.</span>
                </div>
            @endif

            @yield('content')

            @hasSection('quick_actions')
                <section class="card quick-actions" aria-label="إجراءات سريعة">
                    @yield('quick_actions')
                </section>
            @endif
        </main>
    </div>

    @php
        $toastMessage = session('status') ?? session('success');
        $toastError = session('error') ?? ($errors->has('suspended') ? $errors->first('suspended') : null);
        $toastText = $toastError ?? $toastMessage;
        $toastType = $toastError ? 'error' : 'success';
    @endphp

    {{-- دايلوق تأكيد عام مشترك --}}
    <div id="admin-confirm-backdrop" class="admin-confirm-backdrop" hidden aria-hidden="true">
        <div
            class="admin-confirm-dialog"
            role="dialog"
            aria-modal="true"
            aria-labelledby="admin-confirm-title"
            aria-describedby="admin-confirm-desc"
        >
            <div class="admin-confirm-icon" aria-hidden="true">!</div>
            <h3 id="admin-confirm-title" class="admin-confirm-title">تأكيد الحذف</h3>
            <p id="admin-confirm-desc" class="admin-confirm-desc">هل أنت متأكد من تنفيذ هذا الإجراء؟</p>
            <form id="admin-confirm-form" method="POST" class="admin-confirm-actions">
                @csrf
                <input type="hidden" name="_method" id="admin-confirm-method" value="DELETE">
                <button type="button" class="btn" data-confirm-cancel>إلغاء</button>
                <button type="submit" class="btn btn-danger" data-confirm-submit @disabled($isSuspended)>نعم، احذف</button>
            </form>
        </div>
    </div>

    {{-- إشعار Toast سريع في أسفل الطرف --}}
    @if($toastText)
        <div id="admin-toast" class="admin-toast admin-toast--{{ $toastType }}" role="status" aria-live="polite">
            <span class="admin-toast__dot" aria-hidden="true"></span>
            <span class="admin-toast__text">{{ $toastText }}</span>
        </div>
    @endif

    <style>
        .admin-confirm-backdrop {
            position: fixed;
            inset: 0;
            z-index: 999;
            display: grid;
            place-items: center;
            padding: 1rem;
            background: rgba(9, 12, 20, 0.72);
            backdrop-filter: blur(4px);
        }

        .admin-confirm-backdrop[hidden] {
            display: none;
        }

        .admin-confirm-dialog {
            width: min(100%, 26rem);
            padding: 1.5rem;
            border-radius: 1rem;
            border: 1px solid var(--border, #2a3042);
            background: var(--surface, #141824);
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
            display: grid;
            gap: 0.75rem;
            text-align: right;
            animation: adminDialogPop 170ms cubic-bezier(0.22, 1, 0.36, 1);
        }

        .admin-confirm-icon {
            width: 2.35rem;
            height: 2.35rem;
            border-radius: 999px;
            display: grid;
            place-items: center;
            font-weight: 800;
            font-size: 1.15rem;
            color: #fca5a5;
            background: rgba(239, 68, 68, 0.16);
            border: 1px solid rgba(239, 68, 68, 0.38);
        }

        .admin-confirm-title {
            margin: 0;
            font-size: 1.12rem;
            font-weight: 700;
        }

        .admin-confirm-desc {
            margin: 0;
            color: var(--muted, #9aa4bf);
            font-size: 0.94rem;
            line-height: 1.65;
        }

        .admin-confirm-actions {
            margin-top: 0.4rem;
            display: flex;
            justify-content: flex-end;
            gap: 0.6rem;
        }

        .admin-toast {
            position: fixed;
            bottom: 1.15rem;
            inset-inline-start: 1.15rem;
            z-index: 1000;
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            max-width: min(92vw, 24rem);
            padding: 0.78rem 1rem;
            border-radius: 0.85rem;
            background: rgba(16, 22, 34, 0.96);
            color: #f8fafc;
            box-shadow: 0 14px 34px rgba(0, 0, 0, 0.38);
            font-size: 0.9rem;
            font-weight: 600;
            opacity: 1;
            transform: translateY(0);
            transition: opacity 280ms ease, transform 280ms ease;
        }

        .admin-toast--success {
            border: 1px solid rgba(34, 197, 94, 0.38);
        }

        .admin-toast--error {
            border: 1px solid rgba(239, 68, 68, 0.45);
        }

        .admin-toast.is-hiding {
            opacity: 0;
            transform: translateY(10px);
            pointer-events: none;
        }

        .admin-toast__dot {
            width: 0.55rem;
            height: 0.55rem;
            border-radius: 999px;
            flex: 0 0 auto;
        }

        .admin-toast--success .admin-toast__dot {
            background: #22c55e;
        }

        .admin-toast--error .admin-toast__dot {
            background: #ef4444;
        }

        @keyframes adminDialogPop {
            from {
                opacity: 0;
                transform: translateY(8px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
    </style>

    <script>
        (() => {
            const isSuspended = document.body?.dataset?.userSuspended === '1';
            const isProfilePage = document.body?.dataset?.profilePage === '1';

            if (isSuspended && !isProfilePage) {
                const addAndMutationSelectors = [
                    'main form button[type="submit"]',
                    'main form input[type="submit"]',
                    'main .btn-danger',
                    'main [data-confirm-trigger]',
                    'main a[href*="/create"]',
                    'main a[href*="/edit"]',
                    '.topbar-center a[href*="/create"]',
                    '.topbar-center [data-create-action]',
                    '.quick-actions a[href*="/create"]',
                    '.quick-actions [data-create-action]',
                ].join(', ');

                document.querySelectorAll(addAndMutationSelectors).forEach((el) => {
                    if (el.closest('form[action$="/logout"]')) return;
                    if (el.closest('form[action*="/admin/profile"]')) return;

                    if (el instanceof HTMLButtonElement || el instanceof HTMLInputElement) {
                        el.disabled = true;
                    }
                    el.setAttribute('aria-disabled', 'true');
                    if (el instanceof HTMLAnchorElement) {
                        el.setAttribute('tabindex', '-1');
                    }
                    el.classList.add('is-suspended-disabled');
                });

                document.addEventListener('submit', (e) => {
                    const targetForm = e.target instanceof HTMLFormElement ? e.target : null;
                    if (!targetForm) return;
                    if (
                        targetForm.action &&
                        (targetForm.action.endsWith('/logout') || targetForm.action.includes('/admin/profile'))
                    ) {
                        return;
                    }

                    const methodInput = targetForm.querySelector('input[name="_method"]');
                    const effectiveMethod = (methodInput?.value || targetForm.method || 'GET').toUpperCase();
                    if (effectiveMethod !== 'GET' && effectiveMethod !== 'HEAD') {
                        e.preventDefault();
                    }
                }, true);
            }

            const backdrop = document.getElementById('admin-confirm-backdrop');
            const form = document.getElementById('admin-confirm-form');
            const methodInput = document.getElementById('admin-confirm-method');
            const titleEl = document.getElementById('admin-confirm-title');
            const descEl = document.getElementById('admin-confirm-desc');
            const cancelBtn = backdrop?.querySelector('[data-confirm-cancel]');
            const submitBtn = backdrop?.querySelector('[data-confirm-submit]');
            let lastTrigger = null;
            let defaultSubmitText = 'نعم، احذف';

            const closeDialog = () => {
                if (!backdrop) return;
                backdrop.hidden = true;
                backdrop.setAttribute('aria-hidden', 'true');
                if (submitBtn) {
                    submitBtn.disabled = isSuspended;
                    submitBtn.textContent = defaultSubmitText;
                }
                if (lastTrigger instanceof HTMLElement) {
                    lastTrigger.focus();
                }
            };

            document.addEventListener('click', (e) => {
                const trigger = e.target instanceof Element ? e.target.closest('[data-confirm-trigger]') : null;
                if (!trigger || !backdrop || !form) return;

                if (isSuspended) {
                    e.preventDefault();
                    return;
                }

                lastTrigger = trigger;
                form.setAttribute('action', trigger.getAttribute('data-confirm-action') || '');
                if (methodInput) {
                    methodInput.value = trigger.getAttribute('data-confirm-method') || 'DELETE';
                }
                if (titleEl) {
                    titleEl.textContent = trigger.getAttribute('data-confirm-title') || 'تأكيد الحذف';
                }
                if (descEl) {
                    descEl.textContent = trigger.getAttribute('data-confirm-message') || 'هل أنت متأكد من تنفيذ هذا الإجراء؟';
                }
                defaultSubmitText = trigger.getAttribute('data-confirm-submit-text') || 'نعم، احذف';
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = defaultSubmitText;
                }

                backdrop.hidden = false;
                backdrop.setAttribute('aria-hidden', 'false');
                cancelBtn?.focus();
            });

            cancelBtn?.addEventListener('click', closeDialog);

            backdrop?.addEventListener('click', (e) => {
                if (e.target === backdrop) closeDialog();
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && backdrop && !backdrop.hidden) {
                    closeDialog();
                }
            });

            form?.addEventListener('submit', (e) => {
                if (isSuspended) {
                    e.preventDefault();
                    return;
                }
                if (submitBtn) {
                    submitBtn.disabled = true;
                    submitBtn.textContent = 'جارٍ التنفيذ...';
                }
            });

            const toast = document.getElementById('admin-toast');
            if (toast) {
                window.setTimeout(() => {
                    toast.classList.add('is-hiding');
                    window.setTimeout(() => toast.remove(), 300);
                }, 2400);
            }
        })();
    </script>
</body>
</html>

@php
    $adminUser = auth()->user();
    $adminName = $adminUser?->name ?? 'المسؤول';
    $adminAvatar = $adminUser?->avatar_url ?? $adminUser?->avatar ?? $adminUser?->photo_url ?? null;
    $adminInitial = mb_strtoupper(mb_substr(trim((string) $adminName), 0, 1));
@endphp

<aside class="sidebar">

    <div class="brand">
        <div class="brand-logo">O</div>
        <div class="brand-info">
            <h2>OFOQ</h2>
            <span>لوحة الإدارة</span>
        </div>
    </div>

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

    <div class="sidebar-section">
        <span class="section-label">إدارة النظام</span>

        <nav class="sidebar-nav">
            <a href="#" class="nav-link" aria-disabled="true">
                <span class="nav-icon">♙</span>
                <span>المسؤولون</span>
            </a>
        </nav>
    </div>

    <div class="sidebar-footer">
        <div class="admin-profile">
            <div class="admin-avatar">
                @if($adminAvatar)
                    <img src="{{ $adminAvatar }}" alt="{{ $adminName }}">
                @else
                    <span>{{ $adminInitial }}</span>
                @endif
            </div>
            <div class="admin-info">
                <strong>{{ $adminName }}</strong>
            </div>
        </div>

        <a href="{{ config('app.frontend_url', 'http://localhost:4321') }}"
           target="_blank"
           rel="noopener noreferrer"
           class="nav-link">
            <span class="nav-icon">↗</span>
            <span>عرض الموقع</span>
        </a>

        <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf
            <button type="submit" class="btn btn-danger logout-btn">تسجيل الخروج</button>
        </form>
    </div>

</aside>

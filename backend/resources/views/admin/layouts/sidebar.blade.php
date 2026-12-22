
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

            <a href="#" class="nav-link">
                <span class="nav-icon">◈</span>
                <span>الخدمات</span>
            </a>

            <a href="#" class="nav-link">
                <span class="nav-icon">▣</span>
                <span>المشاريع</span>
            </a>

            <a href="#" class="nav-link">
                <span class="nav-icon">▤</span>
                <span>المدونة</span>
                <span class="coming-soon">لاحقاً</span>
            </a>

            <a href="#" class="nav-link">
                <span class="nav-icon">▧</span>
                <span>الوسائط</span>
            </a>

        </nav>
    </div>

    <div class="sidebar-section">
        <span class="section-label">إدارة النظام</span>

        <nav class="sidebar-nav">
            <a href="#" class="nav-link">
                <span class="nav-icon">♙</span>
                <span>المسؤولون</span>
            </a>
        </nav>
    </div>

    <div class="sidebar-footer">
        <div class="admin-avatar">A</div>
        <div class="admin-info">
            <strong>مدير النظام</strong>
            <span>Administrator</span>
        </div>
    </div>

</aside>

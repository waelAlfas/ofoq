
<header class="topbar">

    <div class="page-heading">
        <h1>@yield('page-title', 'الرئيسية')</h1>
        <p>@yield('page-description', 'مرحباً بك في لوحة إدارة موقع أفق.')</p>
    </div>

    <div class="topbar-actions">

        <div class="system-status">
            <span class="status-dot"></span>
            النظام يعمل
        </div>

        <button type="button" class="profile-button">
            <span class="profile-avatar">A</span>
            <span>مدير النظام</span>
            <span class="dropdown-arrow">⌄</span>
        </button>

    </div>

</header>


@extends('admin.layouts.app')

@section('title', 'الرئيسية | OFOQ')
@section('page-title', 'الرئيسية')
@section('page-description', 'نظرة عامة على محتوى موقع أفق.')

@section('content')

    <section class="welcome-banner">
        <div>
            <span class="welcome-label">لوحة إدارة OFOQ</span>
            <h2>مرحباً بك في مساحة عملك</h2>
            <p>من هنا يمكنك إدارة محتوى الموقع ومتابعة تحديثاته.</p>
        </div>

        <div class="welcome-symbol">O</div>
    </section>

    <section class="section-heading">
        <div>
            <h2>ملخص المحتوى</h2>
            <p>إحصائيات المحتوى المسجل في الموقع.</p>
        </div>
    </section>

    <section class="stats-grid">

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-icon orange">◈</span>
                <span class="stat-caption">المحتوى</span>
            </div>
            <h3>0</h3>
            <p>إجمالي الخدمات</p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-icon dark">▣</span>
                <span class="stat-caption">المحتوى</span>
            </div>
            <h3>0</h3>
            <p>إجمالي المشاريع</p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-icon blue">▤</span>
                <span class="stat-caption">المحتوى</span>
            </div>
            <h3>0</h3>
            <p>مقالات المدونة</p>
        </div>

        <div class="stat-card">
            <div class="stat-top">
                <span class="stat-icon green">▧</span>
                <span class="stat-caption">الملفات</span>
            </div>
            <h3>0</h3>
            <p>الوسائط المرفوعة</p>
        </div>

    </section>

    <section class="section-heading recent-heading">
        <div>
            <h2>إدارة المحتوى</h2>
            <p>الوصول السريع إلى أقسام الموقع.</p>
        </div>
    </section>

    <section class="quick-grid">

        <a href="#" class="quick-card">
            <span class="quick-icon orange">◈</span>
            <div>
                <h3>إدارة الخدمات</h3>
                <p>إضافة الخدمات وتعديل بياناتها.</p>
            </div>
            <span class="quick-arrow">←</span>
        </a>

        <a href="#" class="quick-card">
            <span class="quick-icon dark">▣</span>
            <div>
                <h3>إدارة المشاريع</h3>
                <p>إضافة المشاريع وإدارة صورها وتفاصيلها.</p>
            </div>
            <span class="quick-arrow">←</span>
        </a>

    </section>

@endsection

@extends('layouts.app')

@section('title', 'أفق | حلول رقمية ومنصات ويب')

@section('content')
    <header class="section" style="border-bottom: 1px solid var(--border); background: radial-gradient(circle at 80% 15%, rgba(255,122,0,.16), transparent 48%);">
        <div class="container">
            <div style="color: var(--accent); font-weight: 700; font-size: 0.9rem;">منصة أفق • OFOQ</div>
            <h1 style="font-size: clamp(2rem, 4.5vw, 3.3rem); line-height: 1.2; margin: 0.75rem 0 1rem; max-width: 18ch;">
                نبني منتجات رقمية واضحة، سريعة، وقابلة للتوسع
            </h1>
            <p style="color: var(--muted); max-width: 58ch; font-size: 1.06rem; margin: 0 0 1.75rem;">
                تصميم وتطوير مواقع ومنصات عربية بهوية متماسكة وتجربة استخدام دقيقة من الفكرة حتى الإطلاق.
            </p>
            <div style="display: flex; gap: 0.85rem; flex-wrap: wrap;">
                <a class="btn btn-primary" href="{{ route('projects.index') }}">استعرض المشاريع</a>
                <a class="btn btn-ghost" href="{{ route('services.index') }}">خدماتنا</a>
            </div>
        </div>
    </header>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <h2 style="margin: 0;">الخدمات</h2>
                    <p class="muted">حلول مصممة لتغطية دورة المنتج بالكامل.</p>
                </div>
                <a class="btn btn-ghost" href="{{ route('services.index') }}">كل الخدمات</a>
            </div>
            <div class="grid-3">
                @foreach($services as $service)
                    <x-service-card :service="$service" />
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="section-head">
                <div>
                    <h2 style="margin: 0;">أحدث المشاريع</h2>
                    <p class="muted">أعمال ومنصات منشورة مؤخراً.</p>
                </div>
                <a class="btn btn-ghost" href="{{ route('projects.index') }}">كل المشاريع</a>
            </div>
            <div class="grid-3">
                @foreach($projects as $project)
                    <x-project-card :project="$project" />
                @endforeach
            </div>
        </div>
    </section>
@endsection

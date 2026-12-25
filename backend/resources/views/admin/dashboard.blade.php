@extends('layouts.admin')

@php use App\Enums\PublishStatus; @endphp

@section('title', 'الرئيسية')
@section('page_title', 'نظرة عامة')

@section('topbar_actions')
    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">+ مشروع جديد</a>
    <a href="{{ route('admin.services.create') }}" class="btn">+ خدمة جديدة</a>
@endsection

@section('content')
    <section class="stats">
        <div class="card">
            <div class="stat-label">إجمالي المشاريع</div>
            <div class="stat-value">{{ $stats['projects_total'] }}</div>
        </div>
        <div class="card">
            <div class="stat-label">المشاريع المنشورة</div>
            <div class="stat-value" style="color: var(--ok-text);">{{ $stats['projects_published'] }}</div>
        </div>
        <div class="card">
            <div class="stat-label">إجمالي الخدمات</div>
            <div class="stat-value">{{ $stats['services_total'] }}</div>
        </div>
    </section>

    <section class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
            <h2 style="margin: 0; font-size: 1.05rem;">أحدث المشاريع</h2>
            <a href="{{ route('admin.projects.index') }}" class="btn">عرض الكل</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>العنوان</th>
                        <th>التصنيف</th>
                        <th>السنة</th>
                        <th>الحالة</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestProjects as $project)
                        @php $isPublished = $project->status === PublishStatus::Published; @endphp
                        <tr>
                            <td><strong>{{ $project->title }}</strong></td>
                            <td>{{ $project->category ?: '—' }}</td>
                            <td>{{ $project->year ?: '—' }}</td>
                            <td>
                                <span class="badge {{ $isPublished ? 'badge-ok' : 'badge-warn' }}">
                                    {{ $project->status?->label() ?? 'مسودة' }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('admin.projects.edit', $project) }}" class="btn">تعديل</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="color: var(--muted); text-align: center;">لا توجد مشاريع بعد.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection

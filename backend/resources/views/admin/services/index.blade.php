@extends('layouts.admin')

@php use App\Enums\PublishStatus; @endphp

@section('title', 'الخدمات')
@section('page_title', 'إدارة الخدمات')

@section('topbar_actions')
    <a href="{{ route('admin.services.create') }}" class="btn btn-primary">+ إضافة خدمة</a>
@endsection

@section('content')
    <div class="card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>الترتيب</th>
                    <th>الأيقونة</th>
                    <th>الخدمة</th>
                    <th>الحالة</th>
                    <th>الميزات</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                    @php $isPublished = $service->status === PublishStatus::Published; @endphp
                    <tr>
                        <td>{{ $service->sort_order }}</td>
                        <td>{{ $service->icon ?: '◆' }}</td>
                        <td><strong>{{ $service->title }}</strong></td>
                        <td>
                            <span class="badge {{ $isPublished ? 'badge-ok' : 'badge-warn' }}">
                                {{ $service->status?->label() ?? 'مسودة' }}
                            </span>
                        </td>
                        <td>{{ is_array($service->features) ? count($service->features) : 0 }}</td>
                        <td style="display: flex; gap: 0.45rem; flex-wrap: wrap;">
                            <a href="{{ route('admin.services.edit', $service) }}" class="btn">تعديل</a>
                            <button
                                type="button"
                                class="btn btn-danger"
                                data-confirm-trigger
                                data-confirm-action="{{ route('admin.services.destroy', $service) }}"
                                data-confirm-method="DELETE"
                                data-confirm-title="حذف الخدمة"
                                data-confirm-message="سيتم حذف الخدمة «{{ $service->title }}» نهائياً. هل أنت متأكد؟"
                                data-confirm-submit-text="نعم، احذف"
                            >
                                حذف
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="color: var(--muted); text-align: center;">لا توجد خدمات مضافة.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $services->links() }}</div>
@endsection

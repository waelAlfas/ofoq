@extends('layouts.admin')

@php use App\Enums\PublishStatus; @endphp

@section('title', 'المشاريع')
@section('page_title', 'إدارة المشاريع')

@section('topbar_actions')
    <a href="{{ route('admin.projects.create') }}" class="btn btn-primary">+ إضافة مشروع</a>
@endsection

@section('content')
    <div class="card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>الترتيب</th>
                    <th>العنوان</th>
                    <th>التصنيف</th>
                    <th>السنة</th>
                    <th>الحالة</th>
                    <th>إجراءات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($projects as $project)
                    @php $isPublished = $project->status === PublishStatus::Published; @endphp
                    <tr>
                        <td>{{ $project->sort_order }}</td>
                        <td><strong>{{ $project->title }}</strong></td>
                        <td>{{ $project->category ?: '—' }}</td>
                        <td>{{ $project->year ?: '—' }}</td>
                        <td>
                            <span class="badge {{ $isPublished ? 'badge-ok' : 'badge-warn' }}">
                                {{ $project->status?->label() ?? 'مسودة' }}
                            </span>
                        </td>
                        <td style="display: flex; gap: 0.45rem; flex-wrap: wrap;">
                            <a href="{{ route('admin.projects.edit', $project) }}" class="btn">تعديل</a>
                            <button
                                type="button"
                                class="btn btn-danger"
                                data-confirm-trigger
                                data-confirm-action="{{ route('admin.projects.destroy', $project) }}"
                                data-confirm-method="DELETE"
                                data-confirm-title="تأكيد حذف المشروع"
                                data-confirm-message="هل أنت متأكد من حذف «{{ $project->title }}»؟ لا يمكن التراجع عن هذا الإجراء."
                                data-confirm-submit-text="نعم، احذف"
                            >
                                حذف
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="color: var(--muted); text-align: center;">لا توجد مشاريع بعد.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $projects->links() }}</div>
@endsection

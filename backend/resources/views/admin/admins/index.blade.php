@extends('layouts.admin')

@section('title', 'المسؤولون')
@section('page_title', 'المسؤولون')

@section('topbar_actions')
    <a href="{{ route('admin.admins.create') }}" class="btn btn-primary">+ مسؤول جديد</a>
@endsection

@section('content')
    @php
        $isCurrentSuspended = (bool) (auth()->user()?->isSuspended() ?? false);
    @endphp

    @if(session('error'))
        <div class="suspension-banner" role="alert" style="margin-bottom: 1rem;">
            <span>!</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="suspension-banner" role="alert" style="margin-bottom: 1rem;">
            <span>!</span>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    <section class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>الصورة</th>
                        <th>الاسم</th>
                        <th>البريد الإلكتروني</th>
                        <th>الدور</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admins as $admin)
                        @php
                            $avatarRaw = $admin->avatar_url ?? $admin->avatar ?? $admin->photo_url ?? null;
                            $avatarUrl = null;

                            if (is_string($avatarRaw) && $avatarRaw !== '') {
                                $avatarUrl = preg_match('#^https?://#i', $avatarRaw)
                                    ? $avatarRaw
                                    : \Illuminate\Support\Facades\Storage::disk('public')->url(ltrim($avatarRaw, '/'));
                            }

                            $initial = mb_strtoupper(mb_substr(trim((string) ($admin->name ?? 'م')), 0, 1));
                            $isSelf = auth()->id() === $admin->id;
                            $editUrl = $isSelf ? route('admin.profile.edit') : route('admin.admins.edit', $admin);
                        @endphp
                        <tr>
                            <td>
                                <span class="avatar" style="width: 40px; height: 40px; font-size: 0.95rem;">
                                    @if($avatarUrl)
                                        <img src="{{ $avatarUrl }}" alt="{{ $admin->name }}">
                                    @else
                                        <span>{{ $initial }}</span>
                                    @endif
                                </span>
                            </td>
                            <td>{{ $admin->name }}</td>
                            <td>{{ $admin->email }}</td>
                            <td>
                                @if($admin->isSuperAdmin())
                                    <span class="badge badge-ok">مدير عام</span>
                                @else
                                    <span class="badge badge-warn">محرر محتوى</span>
                                @endif
                            </td>
                            <td>
                                @if($admin->isSuspended())
                                    <span class="badge badge-warn">معلّق</span>
                                @else
                                    <span class="badge badge-ok">نشط</span>
                                @endif
                            </td>
                            <td style="display: flex; gap: 0.45rem; flex-wrap: wrap; align-items: center;">
                                <a href="{{ $editUrl }}" class="btn">
                                    {{ $isSelf ? 'ملفي الشخصي' : 'تعديل' }}
                                </a>

                                @unless($isSelf)
                                    <form method="POST"
                                          action="{{ route('admin.admins.role', $admin) }}"
                                          style="display: inline-flex; align-items: center; margin: 0;">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role"
                                                aria-label="تغيير صلاحية {{ $admin->name }}"
                                                onchange="this.form.submit()"
                                                @disabled($isCurrentSuspended)
                                                class="{{ $isCurrentSuspended ? 'is-suspended-disabled' : '' }}"
                                                style="padding: 0.45rem 0.6rem; border-radius: 8px; border: 1px solid var(--border); background: var(--bg); font-family: inherit; font-size: 0.85rem;">
                                            <option value="{{ \App\Models\User::ROLE_EDITOR }}" @selected($admin->role === \App\Models\User::ROLE_EDITOR)>
                                                محرر محتوى
                                            </option>
                                            <option value="{{ \App\Models\User::ROLE_SUPER_ADMIN }}" @selected($admin->role === \App\Models\User::ROLE_SUPER_ADMIN)>
                                                مدير عام
                                            </option>
                                        </select>
                                    </form>

                                    <button
                                        type="button"
                                        class="btn"
                                        data-confirm-trigger
                                        data-confirm-action="{{ route('admin.admins.toggle-suspend', $admin) }}"
                                        data-confirm-method="PATCH"
                                        data-confirm-title="{{ $admin->isSuspended() ? 'تفعيل الحساب' : 'تعليق الحساب' }}"
                                        data-confirm-message="{{ $admin->isSuspended() ? 'هل تريد إعادة تفعيل هذا الحساب؟' : 'سيتم تعليق الحساب ومنعه من التعديل. هل تريد المتابعة؟' }}"
                                        data-confirm-submit-text="{{ $admin->isSuspended() ? 'تفعيل' : 'تعليق' }}"
                                    >
                                        {{ $admin->isSuspended() ? 'تفعيل' : 'تعليق' }}
                                    </button>

                                    <button
                                        type="button"
                                        class="btn btn-danger"
                                        data-confirm-trigger
                                        data-confirm-action="{{ route('admin.admins.destroy', $admin) }}"
                                        data-confirm-method="DELETE"
                                        data-confirm-title="طرد المسؤول"
                                        data-confirm-message="سيتم حذف حساب {{ $admin->name }} نهائياً. هل أنت متأكد؟"
                                        data-confirm-submit-text="نعم، اطرد"
                                    >
                                        طرد
                                    </button>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">لا يوجد مسؤولون.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 1rem;">
            {{ $admins->links() }}
        </div>
    </section>
@endsection

@extends('layouts.admin')

@php
    use Illuminate\Support\Facades\Storage;

    $avatarPath = $user?->avatar;
    $avatarUrl = $user?->avatar_url
        ?? ($avatarPath
            ? (str_starts_with($avatarPath, 'http') ? $avatarPath : Storage::disk('public')->url($avatarPath))
            : null);
    $initial = mb_strtoupper(mb_substr(trim((string) ($user?->name ?? 'م')), 0, 1));
    $hasPasswordErrors = $errors->hasAny(['current_password', 'password', 'password_confirmation']);
@endphp

@section('title', 'الملف الشخصي')
@section('page_title', 'الملف الشخصي')
@section('hide_top_errors', '1')

@section('content')
    <form class="card"
          style="display: grid; gap: 1.5rem;"
          method="POST"
          enctype="multipart/form-data"
          action="{{ route('admin.profile.update') }}">
        @csrf
        @method('PATCH')

        <div class="profile-avatar-row">
            <div id="profile-avatar-preview" class="profile-avatar-box" data-initial="{{ $initial }}">
                @if($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="{{ $user->name }}">
                @else
                    <span>{{ $initial }}</span>
                @endif
            </div>

            <div class="profile-avatar-actions">
                <input id="avatar" type="file" name="avatar" accept="image/jpeg,image/png,image/webp" hidden>
                <input id="remove-avatar-input" type="hidden" name="remove_avatar" value="{{ old('remove_avatar', 0) }}">

                <button type="button" id="replace-avatar-btn" class="btn">استبدال الصورة</button>

                @if($avatarPath || $avatarUrl)
                    <button type="button" id="remove-avatar-btn" class="btn btn-danger">حذف الصورة</button>
                @endif
            </div>
        </div>

        <div class="form-grid profile-grid">
            <div class="field profile-field">
                <label for="name">الاسم *</label>
                <input id="name" name="name" value="{{ old('name', $user->name) }}" required maxlength="150">
                @error('name')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>

            <div class="field profile-field">
                <label for="email">البريد الإلكتروني *</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="255">
                @error('email')
                    <span class="field-error">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="profile-divider">
            <h2 class="profile-section-title">تغيير كلمة المرور</h2>

            <div class="form-grid profile-grid {{ $hasPasswordErrors ? 'has-errors' : '' }}" style="margin-top: 0.75rem;">
                <div class="field profile-field">
                    <label for="current_password">كلمة المرور الحالية</label>
                    <input id="current_password" type="password" name="current_password" autocomplete="current-password">
                    @error('current_password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field profile-field">
                    <label for="password">كلمة المرور الجديدة</label>
                    <input id="password" type="password" name="password" autocomplete="new-password">
                    @error('password')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>

                <div class="field profile-field">
                    <label for="password_confirmation">تأكيد كلمة المرور الجديدة</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" autocomplete="new-password">
                    @error('password_confirmation')
                        <span class="field-error">{{ $message }}</span>
                    @enderror
                </div>
            </div>
        </div>

        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap; align-items: center;">
            <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
            <a href="{{ route('admin.dashboard') }}" class="btn">رجوع</a>
        </div>
    </form>

    <div class="card" style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
        <div>
            <h3 style="margin: 0 0 0.2rem; font-size: 1rem; font-weight: 800;">الجلسة</h3>
            <p style="margin: 0; color: var(--muted); font-size: 0.88rem;">إنهاء الجلسة الحالية والعودة إلى صفحة تسجيل الدخول.</p>
        </div>

        <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
            @csrf
            <button type="submit" class="btn btn-danger">تسجيل الخروج</button>
        </form>
    </div>

    <style>
        .profile-avatar-row {
            display: flex;
            align-items: center;
            gap: 1.15rem;
            flex-wrap: wrap;
            padding-bottom: 1.15rem;
            border-bottom: 1px solid var(--border);
        }

        .profile-avatar-box {
            width: 84px;
            height: 84px;
            border-radius: 999px;
            overflow: hidden;
            border: 2px solid var(--border);
            background: var(--accent-soft);
            color: var(--accent);
            display: grid;
            place-items: center;
            font-size: 1.8rem;
            font-weight: 800;
            flex-shrink: 0;
        }

        .profile-avatar-box img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 20%;
            display: block;
        }

        .profile-avatar-actions {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            flex-wrap: wrap;
        }

        .profile-grid {
            align-items: start;
        }

        .profile-grid.has-errors {
            padding-bottom: 1.5rem;
        }

        .profile-field {
            position: relative;
        }

        .field-error {
            position: absolute;
            top: 100%;
            inset-inline-start: 0;
            margin-top: 0.3rem;
            color: var(--danger-text);
            font-size: 0.82rem;
            font-weight: 600;
            line-height: 1.35;
        }

        .profile-divider {
            padding-top: 1rem;
            border-top: 1px solid var(--border);
        }

        .profile-section-title {
            margin: 0 0 0.2rem;
            font-size: 1.05rem;
            font-weight: 800;
        }
    </style>

    <script>
        (() => {
            const input = document.getElementById('avatar');
            const replaceBtn = document.getElementById('replace-avatar-btn');
            const removeBtn = document.getElementById('remove-avatar-btn');
            const removeInput = document.getElementById('remove-avatar-input');
            const preview = document.getElementById('profile-avatar-preview');
            if (!input || !preview) return;

            const renderInitial = () => {
                const initial = preview.dataset.initial || 'م';
                preview.innerHTML = `<span>${initial}</span>`;
            };

            replaceBtn?.addEventListener('click', () => input.click());

            removeBtn?.addEventListener('click', () => {
                input.value = '';
                if (removeInput) removeInput.value = '1';
                renderInitial();
            });

            input.addEventListener('change', () => {
                const file = input.files?.[0];
                if (!file) return;

                if (removeInput) removeInput.value = '0';
                const url = URL.createObjectURL(file);
                preview.innerHTML = '';
                const img = document.createElement('img');
                img.src = url;
                img.alt = file.name;
                preview.appendChild(img);
            });
        })();
    </script>
@endsection

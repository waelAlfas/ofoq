@extends('layouts.admin')

@section('title', 'تعديل مسؤول')
@section('page_title', 'تعديل مسؤول')

@section('content')
    <form class="card" style="display: grid; gap: 1.25rem;" method="POST" action="{{ route('admin.admins.update', $admin) }}">
        @csrf
        @method('PATCH')

        <div class="form-grid">
            <div class="field">
                <label for="name">الاسم *</label>
                <input id="name" name="name" value="{{ old('name', $admin->name) }}" required maxlength="150">
            </div>

            <div class="field">
                <label for="email">البريد الإلكتروني *</label>
                <input id="email" type="email" name="email" value="{{ old('email', $admin->email) }}" required maxlength="255">
            </div>

            <div class="field">
                <label for="role">الدور *</label>
                <select id="role" name="role" required @disabled(auth()->id() === $admin->id)>
                    <option value="editor" @selected(old('role', $admin->role) === 'editor')>محرر محتوى</option>
                    <option value="super_admin" @selected(old('role', $admin->role) === 'super_admin')>مدير عام</option>
                </select>
                @if(auth()->id() === $admin->id)
                    <input type="hidden" name="role" value="{{ $admin->role }}">
                @endif
            </div>
        </div>

        <div class="form-grid">
            <div class="field">
                <label for="password">كلمة مرور جديدة (اختياري)</label>
                <input id="password" type="password" name="password">
            </div>

            <div class="field">
                <label for="password_confirmation">تأكيد كلمة المرور الجديدة</label>
                <input id="password_confirmation" type="password" name="password_confirmation">
            </div>
        </div>

        <div style="display: flex; gap: 0.75rem;">
            <button type="submit" class="btn btn-primary">تحديث</button>
            <a href="{{ route('admin.admins.index') }}" class="btn">رجوع</a>
        </div>
    </form>
@endsection

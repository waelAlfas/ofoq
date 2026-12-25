@extends('layouts.admin')

@section('title', 'إضافة مسؤول')
@section('page_title', 'إضافة مسؤول')

@section('content')
    <form class="card" style="display: grid; gap: 1.25rem;" method="POST" action="{{ route('admin.admins.store') }}">
        @csrf

        @if($errors->any())
            <div class="suspension-banner" role="alert">
                <ul style="margin: 0; padding-inline-start: 1.2rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="form-grid">
            <div class="field">
                <label for="name">الاسم *</label>
                <input id="name" name="name" value="{{ old('name') }}" required maxlength="150">
            </div>

            <div class="field">
                <label for="email">البريد الإلكتروني *</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required maxlength="255">
            </div>

            <div class="field">
                <label for="role">الدور *</label>
                <select id="role" name="role" required>
                    <option value="editor" @selected(old('role') === 'editor')>محرر محتوى</option>
                    <option value="super_admin" @selected(old('role') === 'super_admin')>مدير عام</option>
                </select>
            </div>
        </div>

        <div class="form-grid">
            <div class="field">
                <label for="password">كلمة المرور *</label>
                <input id="password" type="password" name="password" required minlength="8">
            </div>

            <div class="field">
                <label for="password_confirmation">تأكيد كلمة المرور *</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required minlength="8">
            </div>
        </div>

        <div style="display: flex; gap: 0.75rem;">
            <button type="submit" class="btn btn-primary">حفظ</button>
            <a href="{{ route('admin.admins.index') }}" class="btn">رجوع</a>
        </div>
    </form>
@endsection

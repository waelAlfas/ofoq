@extends('layouts.admin')

@php
    use App\Enums\PublishStatus;
    $currentStatus = old('status', $service->status?->value ?? PublishStatus::Draft->value);
@endphp

@section('title', $service->exists ? 'تعديل خدمة' : 'خدمة جديدة')
@section('page_title', $service->exists ? 'تعديل: ' . $service->title : 'إضافة خدمة جديدة')

@section('content')
    <form class="card" style="display: grid; gap: 1.25rem;"
          method="POST"
          enctype="multipart/form-data"
          action="{{ $service->exists ? route('admin.services.update', $service) : route('admin.services.store') }}">
        @csrf
        @if($service->exists) @method('PUT') @endif

        <div class="form-grid">
            <div class="field">
                <label>عنوان الخدمة *</label>
                <input name="title" value="{{ old('title', $service->title) }}" required maxlength="150">
            </div>
            <div class="field">
                <label>الرابط المختصر (slug)</label>
                <input name="slug" value="{{ old('slug', $service->slug) }}" maxlength="180" placeholder="يُولّد تلقائياً إن تُرك فارغاً">
            </div>
            <div class="field">
                <label>مفتاح الأيقونة (icon)</label>
                <input name="icon" value="{{ old('icon', $service->icon) }}" placeholder="globe, bag, code...">
            </div>
            <div class="field">
                <label>الحالة</label>
                <select name="status">
                    @foreach(PublishStatus::options() as $value => $label)
                        <option value="{{ $value }}" @selected($currentStatus === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label>الترتيب</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" min="0">
            </div>
            <div class="field">
                <label>صورة الخدمة</label>
                <input type="file" name="image" accept="image/*">
            </div>
        </div>

        <div class="field">
            <label>ملخص قصير</label>
            <textarea name="summary" rows="2" maxlength="500">{{ old('summary', $service->summary) }}</textarea>
        </div>

        <div class="field">
            <label>الوصف الكامل</label>
            <textarea name="description" rows="4">{{ old('description', $service->description) }}</textarea>
        </div>

        <div class="field">
            <label>ماذا تشمل الخدمة؟ (ميزة واحدة في كل سطر)</label>
            <textarea name="features_text" rows="4" placeholder="تصميم واجهات RTL&#10;برمجة لوحة تحكم&#10;تحسين الأداء">{{ old('features_text', is_array($service->features) ? implode("\n", $service->features) : '') }}</textarea>
        </div>

        <div class="form-grid">
            <div class="field">
                <label>Meta Title</label>
                <input name="meta_title" value="{{ old('meta_title', $service->meta_title) }}" maxlength="160">
            </div>
            <div class="field">
                <label>Meta Description</label>
                <input name="meta_description" value="{{ old('meta_description', $service->meta_description) }}" maxlength="300">
            </div>
        </div>

        <div style="display: flex; gap: 0.75rem;">
            <button type="submit" class="btn btn-primary">{{ $service->exists ? 'حفظ التعديلات' : 'إنشاء الخدمة' }}</button>
            <a href="{{ route('admin.services.index') }}" class="btn">إلغاء</a>
        </div>
    </form>
@endsection

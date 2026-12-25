@extends('layouts.admin')

@php
    use App\Enums\PublishStatus;
    use Illuminate\Support\Facades\Storage;

    $currentStatus = old('status', $project->status?->value ?? PublishStatus::Draft->value);

    $rawTags = $project->tags ?? [];
    $tagsText = old(
        'tags_text',
        is_array($rawTags)
            ? implode("\n", array_filter($rawTags))
            : (is_string($rawTags) ? $rawTags : '')
    );

    $coverUrl = $project->cover_image
        ? Storage::disk('public')->url($project->cover_image)
        : null;

    $removedGallery = (array) old('remove_gallery', []);

    $galleryItems = collect(is_array($project->gallery) ? $project->gallery : [])
        ->filter(fn ($path) => is_string($path) && trim($path) !== '')
        ->map(fn ($path) => [
            'path' => $path,
            'url' => Storage::disk('public')->url($path),
            'marked_for_delete' => in_array($path, $removedGallery, true),
        ])
        ->values();
@endphp

@section('title', $project->exists ? 'تعديل مشروع' : 'مشروع جديد')
@section('page_title', $project->exists ? 'تعديل: ' . $project->title : 'إضافة مشروع جديد')

@section('content')
    @if ($errors->any())
        <div class="card" style="border-color: #ef4444; margin-bottom: 1rem;">
            <strong style="display: block; margin-bottom: 0.4rem; color: #ef4444;">يرجى مراجعة الحقول التالية:</strong>
            <ul style="margin: 0; padding-inline-start: 1.25rem;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="card" style="display: grid; gap: 1.25rem;"
          method="POST"
          enctype="multipart/form-data"
          action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}">
        @csrf
        @if($project->exists) @method('PUT') @endif

        <div class="form-grid">
            <div class="field">
                <label for="title">عنوان المشروع *</label>
                <input id="title" name="title" value="{{ old('title', $project->title) }}" required maxlength="180">
            </div>
            <div class="field">
                <label for="slug">الرابط المختصر (slug)</label>
                <input id="slug" name="slug" value="{{ old('slug', $project->slug) }}" maxlength="200" placeholder="يُولّد تلقائياً إن تُرك فارغاً">
            </div>
            <div class="field">
                <label for="category">التصنيف</label>
                <input id="category" name="category" value="{{ old('category', $project->category) }}" placeholder="تجارة، صحة، تعليم...">
            </div>
            <div class="field">
                <label for="year">السنة</label>
                <input id="year" type="number" name="year" value="{{ old('year', $project->year) }}" placeholder="2026">
            </div>
            <div class="field">
                <label for="status">الحالة</label>
                <select id="status" name="status">
                    @foreach(PublishStatus::options() as $value => $label)
                        <option value="{{ $value }}" @selected($currentStatus === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field">
                <label for="sort_order">الترتيب</label>
                <input id="sort_order" type="number" name="sort_order" value="{{ old('sort_order', $project->sort_order ?? 0) }}" min="0">
            </div>
            <div class="field">
                <label for="client_name">اسم العميل</label>
                <input id="client_name" name="client_name" value="{{ old('client_name', $project->client_name) }}">
            </div>
            <div class="field">
                <label for="project_url">رابط المشروع</label>
                <input id="project_url" type="url" name="project_url" value="{{ old('project_url', $project->project_url) }}" placeholder="https://...">
            </div>
        </div>

        <div class="field">
            <label for="summary">ملخص قصير</label>
            <textarea id="summary" name="summary" rows="2" maxlength="500">{{ old('summary', $project->summary) }}</textarea>
        </div>

        <div class="field">
            <label for="description">الوصف الكامل</label>
            <textarea id="description" name="description" rows="4">{{ old('description', $project->description) }}</textarea>
        </div>

        <div class="field">
            <label for="tags_text">الميزات / الوسوم (كل ميزة في سطر أو مفصولة بفاصلة)</label>
            <textarea id="tags_text" name="tags_text" rows="5" class="features-textarea" placeholder="لوحة تحكم متكاملة&#10;دعم كامل للغة العربية&#10;سرعة تحميل عالية">{{ $tagsText }}</textarea>
        </div>

        <div class="field">
            <label for="gallery_input">معرض الصور</label>
            <input id="gallery_input" type="file" name="gallery[]" accept="image/*" multiple data-preview-target="gallery-new-preview">

            @if($galleryItems->isNotEmpty())
                <div class="media-gallery-frame" aria-label="صور المعرض الحالية">
                    @foreach($galleryItems as $item)
                        <figure class="media-card {{ $item['marked_for_delete'] ? 'is-removed' : '' }}" data-gallery-card>
                            <button type="button"
                                    class="media-remove-btn"
                                    data-toggle-remove
                                    title="{{ $item['marked_for_delete'] ? 'تراجع عن الحذف' : 'حذف الصورة' }}">
                                {{ $item['marked_for_delete'] ? 'تراجع' : 'حذف' }}
                            </button>
                            <input type="checkbox"
                                   name="remove_gallery[]"
                                   value="{{ $item['path'] }}"
                                   class="media-remove-checkbox"
                                   @checked($item['marked_for_delete'])>
                            <img src="{{ $item['url'] }}" alt="صورة من المعرض" class="media-thumb" loading="lazy">
                            <figcaption title="{{ $item['path'] }}">{{ basename($item['path']) }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            @endif

            <div id="gallery-new-preview" class="media-gallery-frame" aria-live="polite"></div>
        </div>

        <div class="field media-cover-section">
            <label for="cover_image">صورة الغلاف</label>
            <input id="cover_image" type="file" name="cover_image" accept="image/*" data-preview-target="cover-preview">

            <div id="cover-preview" class="media-preview-box">
                @if($coverUrl)
                    <img src="{{ $coverUrl }}" alt="صورة الغلاف الحالية" class="media-thumb">
                    <span class="media-caption">الغلاف الحالي: {{ basename($project->cover_image) }}</span>
                @else
                    <span class="media-caption">لا توجد صورة غلاف حالياً</span>
                @endif
            </div>
        </div>

        <div class="form-grid">
            <div class="field">
                <label for="meta_title">Meta Title</label>
                <input id="meta_title" name="meta_title" value="{{ old('meta_title', $project->meta_title) }}" maxlength="160">
            </div>
            <div class="field">
                <label for="meta_description">Meta Description</label>
                <input id="meta_description" name="meta_description" value="{{ old('meta_description', $project->meta_description) }}" maxlength="300">
            </div>
        </div>

        <div style="display: flex; gap: 0.75rem;">
            <button type="submit" class="btn btn-primary">{{ $project->exists ? 'حفظ التعديلات' : 'إنشاء المشروع' }}</button>
            <a href="{{ route('admin.projects.index') }}" class="btn">إلغاء</a>
        </div>
    </form>

    <style>
        .features-textarea {
            min-height: 8.5rem;
            line-height: 1.7;
            resize: vertical;
        }

        .media-gallery-frame {
            margin-top: 0.65rem;
            display: flex;
            flex-wrap: wrap;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.75rem;
            border: 1px solid var(--border, #2a3042);
            border-radius: 0.85rem;
            background: rgba(255, 255, 255, 0.02);
        }

        .media-gallery-frame:empty {
            display: none;
        }

        .media-card {
            position: relative;
            margin: 0;
            flex: 0 0 8.5rem;
            width: 8.5rem;
            border: 1px solid var(--border, #2a3042);
            border-radius: 0.65rem;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.02);
            transition: opacity 150ms ease, border-color 150ms ease;
        }

        .media-card.is-removed {
            opacity: 0.48;
            border-color: #ef4444;
        }

        .media-remove-checkbox {
            display: none;
        }

        .media-remove-btn {
            position: absolute;
            top: 0.35rem;
            inset-inline-start: 0.35rem;
            z-index: 2;
            padding: 0.18rem 0.48rem;
            border: 0;
            border-radius: 0.4rem;
            font-size: 0.72rem;
            font-weight: 700;
            cursor: pointer;
            color: #fff;
            background: rgba(220, 38, 38, 0.92);
        }

        .media-card.is-removed .media-remove-btn {
            background: rgba(37, 99, 235, 0.92);
        }

        .media-card figcaption {
            padding: 0.3rem 0.45rem;
            font-size: 0.75rem;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            opacity: 0.85;
        }

        .media-cover-section {
            padding-top: 0.35rem;
        }

        .media-preview-box {
            margin-top: 0.65rem;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            border: 1px solid var(--border, #2a3042);
            border-radius: 0.85rem;
            background: rgba(255, 255, 255, 0.02);
        }

        .media-thumb {
            width: 6.5rem;
            height: 4.5rem;
            object-fit: cover;
            display: block;
            border-radius: 0.5rem;
        }

        .media-card .media-thumb {
            width: 100%;
            height: 5rem;
            border-radius: 0;
        }

        .media-caption {
            font-size: 0.82rem;
            opacity: 0.85;
            word-break: break-all;
        }
    </style>

    <script>
        document.querySelectorAll('[data-toggle-remove]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const card = btn.closest('[data-gallery-card]');
                const checkbox = card?.querySelector('input[type="checkbox"][name="remove_gallery[]"]');
                if (!card || !checkbox) return;

                checkbox.checked = !checkbox.checked;
                card.classList.toggle('is-removed', checkbox.checked);
                btn.textContent = checkbox.checked ? 'تراجع' : 'حذف';
                btn.title = checkbox.checked ? 'تراجع عن الحذف' : 'حذف الصورة';
            });
        });

        document.querySelectorAll('input[type="file"][data-preview-target]').forEach((input) => {
            input.addEventListener('change', () => {
                const targetId = input.dataset.previewTarget;
                const container = document.getElementById(targetId);
                if (!container || !input.files) return;

                container.innerHTML = '';
                Array.from(input.files).forEach((file) => {
                    const url = URL.createObjectURL(file);

                    if (input.multiple) {
                        const figure = document.createElement('figure');
                        figure.className = 'media-card';

                        const img = document.createElement('img');
                        img.src = url;
                        img.alt = file.name;
                        img.className = 'media-thumb';

                        const caption = document.createElement('figcaption');
                        caption.textContent = `جديد: ${file.name}`;

                        figure.append(img, caption);
                        container.appendChild(figure);
                    } else {
                        const img = document.createElement('img');
                        img.src = url;
                        img.alt = file.name;
                        img.className = 'media-thumb';

                        const caption = document.createElement('span');
                        caption.className = 'media-caption';
                        caption.textContent = `جديد: ${file.name}`;

                        container.append(img, caption);
                    }
                });
            });
        });
    </script>
@endsection

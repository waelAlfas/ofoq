<?php

use App\Models\Project;
use App\Models\Service;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

Route::prefix('v1')->group(function () {
    //عرض/جلب المشاريع
    Route::get('/projects', function () {
        $query = Project::query()->published()->ordered();

        if ($category = request('category')) {
            $query->where('category', $category);
        }

        $projects = $query->get()->map(fn (Project $p) => [
            'id' => $p->id,
            'title' => $p->title,
            'slug' => $p->slug,
            'category' => $p->category,
            'year' => $p->year,
            'summary' => $p->summary,
            'tags' => $p->tags ?? [],
            'cover_url' => $p->cover_image ? Storage::disk('public')->url($p->cover_image) : null,
            'project_url' => $p->project_url,
        ]);

        return response()->json(['data' => $projects]);
    });

      //عرض تفاصيل مشروع واحد
    Route::get('/projects/{slug}', function (string $slug) {
        $p = Project::query()->published()->where('slug', $slug)->firstOrFail();

        return response()->json([
            'data' => [
                'id' => $p->id,
                'title' => $p->title,
                'slug' => $p->slug,
                'category' => $p->category,
                'year' => $p->year,
                'summary' => $p->summary,
                'description' => $p->description,
                'tags' => $p->tags ?? [],
                'cover_url' => $p->cover_image ? Storage::disk('public')->url($p->cover_image) : null,
                'gallery_urls' => collect($p->gallery ?? [])->map(fn ($path) => Storage::disk('public')->url($path))->all(),
                'client_name' => $p->client_name,
                'project_url' => $p->project_url,
                'meta_title' => $p->meta_title,
                'meta_description' => $p->meta_description,
            ],
        ]);
    });

      //عرض/جلب الخدمات
    Route::get('/services', function () {
        $services = Service::query()->published()->ordered()->get()->map(fn (Service $s) => [
            'id' => $s->id,
            'title' => $s->title,
            'slug' => $s->slug,
            'icon' => $s->icon,
            'summary' => $s->summary,
            'features' => $s->features ?? [],
            'image_url' => $s->image ? Storage::disk('public')->url($s->image) : null,
        ]);

        return response()->json(['data' => $services]);
    });

      //عرض تفاصيل خدمة واحدة
    Route::get('/services/{slug}', function (string $slug) {
        $s = Service::query()->published()->where('slug', $slug)->firstOrFail();

        return response()->json([
            'data' => [
                'id' => $s->id,
                'title' => $s->title,
                'slug' => $s->slug,
                'icon' => $s->icon,
                'summary' => $s->summary,
                'description' => $s->description,
                'features' => $s->features ?? [],
                'image_url' => $s->image ? Storage::disk('public')->url($s->image) : null,
                'meta_title' => $s->meta_title,
                'meta_description' => $s->meta_description,
            ],
        ]);
    });
});

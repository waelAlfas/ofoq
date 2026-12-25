<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PublishStatus;
use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::ordered()->paginate(12);

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.form', ['project' => new Project()]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['cover_image'] = $request->hasFile('cover_image')
            ? $request->file('cover_image')->store('projects/covers', 'public')
            : null;
        $data['gallery'] = $this->storeGallery($request);

        Project::create($data);

        return redirect()
            ->route('admin.projects.index')
            ->with('status', 'تم إنشاء المشروع بنجاح.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.form', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $this->validatedData($request, $project->id);

        if ($request->hasFile('cover_image')) {
            if ($project->cover_image) {
                Storage::disk('public')->delete($project->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('projects/covers', 'public');
        }

        $existingGallery = is_array($project->gallery) ? $project->gallery : [];
        $removeGallery = array_values(array_filter(
            (array) $request->input('remove_gallery', []),
            fn ($path) => is_string($path) && $path !== ''
        ));

        if (! empty($removeGallery)) {
            $toDelete = array_values(array_intersect($existingGallery, $removeGallery));
            if (! empty($toDelete)) {
                Storage::disk('public')->delete($toDelete);
            }
            $existingGallery = array_values(array_diff($existingGallery, $removeGallery));
        }

        $newGallery = $this->storeGallery($request);
        $data['gallery'] = array_values(array_merge($existingGallery, $newGallery));
        unset($data['remove_gallery']);

        $project->update($data);

        return redirect()
            ->route('admin.projects.index')
            ->with('status', 'تم تحديث المشروع بنجاح.');
    }

    public function destroy(Project $project)
    {
        if ($project->cover_image) {
            Storage::disk('public')->delete($project->cover_image);
        }

        if (is_array($project->gallery)) {
            Storage::disk('public')->delete($project->gallery);
        }

        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('status', 'تم حذف المشروع.');
    }

    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['nullable', 'string', 'max:200', Rule::unique('projects', 'slug')->ignore($ignoreId)],
            'category' => ['nullable', 'string', 'max:100'],
            'year' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'summary' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'tags_text' => ['nullable', 'string'],
            'client_name' => ['nullable', 'string', 'max:255'],
            'project_url' => ['nullable', 'url', 'max:2048'],
            'status' => ['required', Rule::enum(PublishStatus::class)],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
            'gallery.*' => ['nullable', 'image', 'max:4096'],
            'remove_gallery' => ['nullable', 'array'],
            'remove_gallery.*' => ['string'],
        ]);

        if (filled($validated['slug'] ?? null)) {
            $validated['slug'] = Str::slug($validated['slug'], '-', 'ar') ?: $validated['slug'];
        } else {
            $validated['slug'] = Project::uniqueSlug($validated['title'], $ignoreId);
        }

        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $rawTagsText = (string) ($validated['tags_text'] ?? '');
        $parts = preg_split('/[\r\n,،]+/u', $rawTagsText) ?: [];
        $validated['tags'] = array_values(array_unique(array_filter(
            array_map(fn ($item) => trim((string) $item), $parts),
            fn ($item) => $item !== ''
        )));
        unset($validated['tags_text']);

        return $validated;
    }

    private function storeGallery(Request $request): array
    {
        if (! $request->hasFile('gallery')) {
            return [];
        }

        $paths = [];
        foreach ($request->file('gallery') as $file) {
            if ($file) {
                $paths[] = $file->store('projects/gallery', 'public');
            }
        }

        return $paths;
    }
}

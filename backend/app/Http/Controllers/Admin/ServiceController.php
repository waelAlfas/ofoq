<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PublishStatus;
use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::ordered()->paginate(12);

        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.form', ['service' => new Service()]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $data['image'] = $request->hasFile('image')
            ? $request->file('image')->store('services', 'public')
            : null;

        Service::create($data);

        return redirect()
            ->route('admin.services.index')
            ->with('status', 'تم إنشاء الخدمة بنجاح.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $this->validatedData($request, $service->id);

        if ($request->hasFile('image')) {
            if ($service->image) {
                Storage::disk('public')->delete($service->image);
            }
            $data['image'] = $request->file('image')->store('services', 'public');
        }

        $service->update($data);

        return redirect()
            ->route('admin.services.index')
            ->with('status', 'تم تحديث الخدمة بنجاح.');
    }

    public function destroy(Service $service)
    {
        if ($service->image) {
            Storage::disk('public')->delete($service->image);
        }

        $service->delete();

        return redirect()
            ->route('admin.services.index')
            ->with('status', 'تم حذف الخدمة.');
    }

    private function validatedData(Request $request, ?int $ignoreId = null): array
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['nullable', 'string', 'max:180', Rule::unique('services', 'slug')->ignore($ignoreId)],
            'icon' => ['nullable', 'string', 'max:50'],
            'summary' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'features_text' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
            'status' => ['required', Rule::enum(PublishStatus::class)],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:300'],
        ]);

        if (filled($validated['slug'] ?? null)) {
            $validated['slug'] = Str::slug($validated['slug'], '-', 'ar') ?: $validated['slug'];
        } else {
            $validated['slug'] = Service::uniqueSlug($validated['title'], $ignoreId);
        }

        $validated['sort_order'] = $validated['sort_order'] ?? 0;
        $validated['features'] = array_values(array_filter(array_map(
            'trim',
            preg_split('/\r\n|\r|\n/', (string) ($validated['features_text'] ?? ''))
        )));
        unset($validated['features_text']);

        return $validated;
    }
}

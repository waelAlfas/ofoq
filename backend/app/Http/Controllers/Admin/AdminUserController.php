<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(): View
    {
        $admins = User::query()
            ->orderByRaw("CASE WHEN role = ? THEN 0 ELSE 1 END", [User::ROLE_SUPER_ADMIN])
            ->latest('id')
            ->paginate(15);

        return view('admin.admins.index', compact('admins'));
    }

    public function create(): View
    {
        return view('admin.admins.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in([User::ROLE_SUPER_ADMIN, User::ROLE_EDITOR])],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
            'is_suspended' => false,
        ]);

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'تمت إضافة المسؤول بنجاح.');
    }

    public function edit(User $admin): View
    {
        return view('admin.admins.edit', compact('admin'));
    }

    public function update(Request $request, User $admin): RedirectResponse
    {
        $currentUser = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($admin->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'role' => ['required', Rule::in([User::ROLE_SUPER_ADMIN, User::ROLE_EDITOR])],
        ]);

        $role = $validated['role'];

        if ($currentUser->id === $admin->id && $role !== User::ROLE_SUPER_ADMIN) {
            return back()->with('error', 'لا يمكنك تغيير صلاحية حسابك الشخصي من مدير عام.');
        }

        if ($admin->isSuperAdmin() && $role !== User::ROLE_SUPER_ADMIN && $this->superAdminsCount() <= 1) {
            return back()->with('error', 'يجب وجود مدير عام واحد على الأقل في النظام.');
        }

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $role,
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        $admin->update($payload);

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'تم تحديث بيانات وصلاحيات المسؤول.');
    }

    public function updateRole(Request $request, User $admin): RedirectResponse
    {
        $currentUser = $request->user();

        $validated = $request->validate([
            'role' => ['required', Rule::in([User::ROLE_SUPER_ADMIN, User::ROLE_EDITOR])],
        ]);

        $role = $validated['role'];

        if ($currentUser->id === $admin->id && $role !== User::ROLE_SUPER_ADMIN) {
            return back()->with('error', 'لا يمكنك تغيير صلاحية حسابك الشخصي من مدير عام.');
        }

        if ($admin->isSuperAdmin() && $role !== User::ROLE_SUPER_ADMIN && $this->superAdminsCount() <= 1) {
            return back()->with('error', 'يجب وجود مدير عام واحد على الأقل في النظام.');
        }

        $admin->update(['role' => $role]);

        return back()->with('success', 'تم تحديث صلاحية الحساب بنجاح.');
    }

    public function toggleSuspend(Request $request, User $admin): RedirectResponse
    {
        if ($request->user()->id === $admin->id) {
            return back()->with('error', 'لا يمكنك تعليق حسابك الشخصي.');
        }

        if (! $admin->is_suspended && $admin->isSuperAdmin() && $this->superAdminsCount() <= 1) {
            return back()->with('error', 'لا يمكن تعليق آخر مدير عام في النظام.');
        }

        $admin->update([
            'is_suspended' => ! $admin->is_suspended,
        ]);

        return back()->with(
            'success',
            $admin->is_suspended ? 'تم تعليق الحساب.' : 'تم تفعيل الحساب.'
        );
    }

    public function destroy(Request $request, User $admin): RedirectResponse
    {
        if ($request->user()->id === $admin->id) {
            return back()->with('error', 'لا يمكنك حذف حسابك الشخصي.');
        }

        if ($admin->isSuperAdmin() && $this->superAdminsCount() <= 1) {
            return back()->with('error', 'لا يمكن حذف آخر مدير عام في النظام.');
        }

        if (is_string($admin->avatar) && $admin->avatar !== '' && ! preg_match('#^https?://#i', $admin->avatar)) {
            Storage::disk('public')->delete($admin->avatar);
        }

        $admin->delete();

        return redirect()
            ->route('admin.admins.index')
            ->with('success', 'تم حذف الحساب نهائياً.');
    }

    private function superAdminsCount(): int
    {
        return User::query()->where('role', User::ROLE_SUPER_ADMIN)->count();
    }
}

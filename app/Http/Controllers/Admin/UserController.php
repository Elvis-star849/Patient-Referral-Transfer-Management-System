<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Facility;
use App\Models\User;
use App\Support\Permissions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()->can(Permissions::USERS_MANAGE), 403);

        $users = User::query()
            ->with(['roles', 'facility'])
            ->when(! $request->user()->isSuperAdmin(), fn ($q) => $q->where('facility_id', $request->user()->facility_id))
            ->when($request->q, fn ($q, $term) => $q->where(function ($inner) use ($term) {
                $inner->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%");
            }))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create(): View
    {
        abort_unless(request()->user()->can(Permissions::USERS_MANAGE), 403);

        return view('admin.users.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->can(Permissions::USERS_MANAGE), 403);

        $data = $this->validated($request);
        $role = $data['role'];
        unset($data['role']);
        $data['password'] = Hash::make($data['password']);
        $data['is_active'] = $request->boolean('is_active');
        $data['facility_id'] = $request->user()->isSuperAdmin() ? ($data['facility_id'] ?? null) : $request->user()->facility_id;

        $user = User::query()->create($data);
        $user->assignRole($role);

        return redirect()->route('admin.users.index')->with('success', 'User created.');
    }

    public function edit(User $user): View
    {
        abort_unless(request()->user()->can(Permissions::USERS_MANAGE), 403);

        return view('admin.users.edit', [
            'user' => $user->load('roles'),
            ...$this->formData(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_unless($request->user()->can(Permissions::USERS_MANAGE), 403);

        $data = $this->validated($request, $user);
        $role = $data['role'];
        unset($data['role']);

        $data['is_active'] = $request->boolean('is_active');

        if (empty($data['password'])) {
            unset($data['password']);
        } else {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);
        $user->syncRoles([$role]);

        return redirect()->route('admin.users.index')->with('success', 'User updated.');
    }

    /**
     * @return array<string, mixed>
     */
    protected function validated(Request $request, ?User $user = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'title' => ['nullable', 'string', 'max:30'],
            'email' => ['required', 'email', 'unique:users,email,'.($user?->id ?? 'NULL')],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => [$user ? 'nullable' : 'required', 'min:8'],
            'facility_id' => ['nullable', 'exists:facilities,id'],
            'role' => ['required', 'exists:roles,name'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function formData(): array
    {
        return [
            'roles' => Role::query()->orderBy('name')->get(),
            'facilities' => Facility::query()->orderBy('name')->get(),
        ];
    }
}

<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::with('roles')->paginate(10);
        return view('admin.user.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::where('guard_name', 'web')->get();

        $doctors = User::role('Doctor')->get();

        return view(
            'admin.user.create',
            compact('roles', 'doctors')
        );
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'name'               => 'required|string|max:255',
                'email'              => 'required|email|unique:users,email',
                'password'           => 'required|string|min:8|confirmed',
                'role'               => 'required|exists:roles,name',

                'assigned_doctor_id' => [
                    Rule::requiredIf(
                        in_array($request->role, ['Assistant', 'Receptionist'])
                    ),
                    'nullable',
                    'exists:users,id',
                ],
            ]);

            // Create user
            $user = User::create([
                'name'               => $request->name,
                'email'              => $request->email,
                'password'           => Hash::make($request->password),
                'assigned_doctor_id' => $request->assigned_doctor_id,

            ]);
            if (in_array($request->role, ['Assistant', 'Receptionist'])) {

                $doctor = User::query()->find($request->assigned_doctor_id);

                if ($doctor) {

                    $hospitalIds = $doctor->hospitals()->pluck('hospitals.id');

                    $user->hospitals()->sync($hospitalIds);
                }
            }

            // Find the role
            $role = Role::where('name', $request->role)
                ->where('guard_name', 'web')
                ->first();

            if ($role) {
                // Assign role to user
                $user->assignRole($role);

                Log::info('User created successfully', [
                    'user_id' => $user->id,
                    'email'   => $user->email,
                    'role'    => $request->role,
                ]);

                return redirect()
                    ->route('users.index')
                    ->with('success', 'User created successfully with role: ' . ucfirst($request->role));
            } else {
                throw new \Exception('Role not found: ' . $request->role);
            }

        } catch (\Exception $e) {
            Log::error('Error creating user: ' . $e->getMessage());
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to create user: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        // Get all roles from database
        $roles = Role::where('guard_name', 'web')->get();

        // Get user's current role
        $userRole = $user->getRoleNames()->first();

        // Get user's permissions (optional)
        $userPermissions = $user->getAllPermissions()->pluck('name')->toArray();

        $doctors = User::role('Doctor')->get();

        return view(
            'admin.user.edit',
            compact(
                'user',
                'roles',
                'userRole',
                'userPermissions',
                'doctors'
            )
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        try {
            $request->validate([
                'name'               => 'required|string|max:255',
                'email'              => [
                    'required',
                    'email',
                    Rule::unique('users')->ignore($user->id),
                ],
                'password'           => 'nullable|string|min:8|confirmed',
                'role'               => 'required|exists:roles,name',

                'assigned_doctor_id' => [
                    Rule::requiredIf(
                        in_array($request->role, ['Assistant', 'Receptionist'])
                    ),
                    'nullable',
                    'exists:users,id',
                ],
            ]);
            $data = [
                'name'  => $request->name,
                'email' => $request->email,
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            if (in_array($request->role, ['Assistant', 'Receptionist'])) {

                $doctor = User::query()->find($request->assigned_doctor_id);

                if ($doctor) {

                    $user->assigned_doctor_id = $doctor->id;

                    // copy doctor's hospital
                    $hospital = $doctor->hospitals()->first();

                    if ($hospital) {

                        // attach hospital to assistant/receptionist
                        $user->hospitals()->sync([$hospital->id]);

                    }

                    $user->save();
                }

            } else {

                $user->assigned_doctor_id = null;
                $user->hospitals()->detach();
                $user->save();
            }

            // Find the role
            $role = Role::where('name', $request->role)
                ->where('guard_name', 'web')
                ->first();

            if ($role) {
                // Sync roles (removes all existing roles and assigns the new one)
                $user->syncRoles([$role]);

                Log::info('User updated successfully', [
                    'user_id' => $user->id,
                    'email'   => $user->email,
                    'role'    => $request->role,
                ]);

                return redirect()
                    ->route('users.index')
                    ->with('success', 'User updated successfully with role: ' . ucfirst($request->role));
            } else {
                throw new \Exception('Role not found: ' . $request->role);
            }

        } catch (\Exception $e) {
            Log::error('Error updating user: ' . $e->getMessage());
            return redirect()
                ->back()
                ->withInput()
                ->with('error', 'Failed to update user: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        try {
            // Remove all roles before deleting
            $user->syncRoles([]);
            $user->delete($user);

            Log::info('User deleted successfully', ['user_id' => $user->id]);

            return redirect()
                ->route('users.index')
                ->with('success', 'User deleted successfully!');

        } catch (\Exception $e) {
            Log::error('Error deleting user: ' . $e->getMessage());
            return redirect()
                ->back()
                ->with('error', 'Failed to delete user: ' . $e->getMessage());
        }
    }
}

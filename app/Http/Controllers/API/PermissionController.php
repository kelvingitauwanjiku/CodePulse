<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
// ADD THESE TWO IMPORTS FOR LARAVEL 12
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class PermissionController extends Controller implements HasMiddleware
{
    /**
     * Define middleware for the controller (Laravel 12 Style).
     */
    public static function middleware(): array
    {
        return [
            // Sanctum is already handled in api.php, but you can keep it here for double safety
            new Middleware('auth:sanctum'),

            // Permissions mapping
            new Middleware('permission:permissions.view', only: ['index', 'show']),
            new Middleware('permission:permissions.create', only: ['store']),
            new Middleware('permission:permissions.update', only: ['update']),
            new Middleware('permission:permissions.delete', only: ['destroy']),
        ];
    }

    // REMOVE THE OLD __construct() ENTIRELY

    /**
     * List all permissions with KPIs.
     */
    public function index()
    {
        $permissions = Permission::query()
            ->withCount(['roles', 'users'])
            ->orderBy('name')
            ->get();

        return response()->json([
            'status' => 'success',
            'kpis' => [
                'total_nodes' => $permissions->count(),
                'active_assignments' => $permissions->sum('roles_count'),
                'orphaned_nodes' => $permissions->where('roles_count', 0)->count(),
            ],
            'data' => $permissions,
        ]);
    }

    /**
     * Create a new permission.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => [
                'required',
                'string',
                'max:60',
                'regex:/^[a-zA-Z0-9\s\.\-_]+$/',
                'unique:permissions,name',
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'validation_error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $normalizedName = $this->normalizePermissionName($request->name);

        $permission = Permission::create([
            'name' => $normalizedName,
            'guard_name' => 'api',
        ]);

        $this->clearPermissionCache();

        return response()->json([
            'status' => 'success',
            'message' => 'Permission created successfully',
            'data' => $permission,
        ], 201);
    }

    /**
     * Show a single permission with relationships.
     */
    public function show(Permission $permission)
    {
        return response()->json([
            'status' => 'success',
            'data' => $permission->load([
                'roles:id,name',
                'users:id,name',
            ]),
        ]);
    }

    /**
     * Update a permission safely.
     */
    public function update(Request $request, Permission $permission)
    {
        $this->blockProtectedPermissions($permission);

        $request->validate([
            'name' => [
                'required',
                'string',
                'max:60',
                Rule::unique('permissions', 'name')->ignore($permission->id),
            ],
        ]);

        $permission->update([
            'name' => $this->normalizePermissionName($request->name),
        ]);

        $this->clearPermissionCache();

        return response()->json([
            'status' => 'success',
            'message' => 'Permission updated successfully',
            'data' => $permission,
        ]);
    }

    /**
     * Delete a permission if safe.
     */
    public function destroy(Permission $permission)
    {
        $this->blockProtectedPermissions($permission);

        if ($permission->roles()->exists()) {
            return response()->json([
                'status' => 'conflict',
                'message' => 'Permission is still assigned to roles',
            ], 409);
        }

        $permission->delete();

        $this->clearPermissionCache();

        return response()->json([
            'status' => 'success',
            'message' => 'Permission deleted successfully',
        ]);
    }

    /* -----------------------------------------------------------------
     | Internal Security Helpers
     |-----------------------------------------------------------------*/

    protected function normalizePermissionName(string $name): string
    {
        return strtolower(
            preg_replace('/\s+/', '.', trim($name))
        );
    }

    protected function clearPermissionCache(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    protected function blockProtectedPermissions(Permission $permission): void
    {
        $protected = [
            'permissions.view',
            'permissions.create',
            'permissions.update',
            'permissions.delete',
            'roles.manage',
            'system.access',
        ];

        if (in_array($permission->name, $protected, true)) {
            abort(403, 'This permission is protected and cannot be modified.');
        }
    }
}

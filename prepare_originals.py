from pathlib import Path

base = Path('tmp/originals')
base.mkdir(parents=True, exist_ok=True)

# 1. app/Http/Kernel.php original
target = base / 'app/Http'
target.mkdir(parents=True, exist_ok=True)
current_kernel = Path('app/Http/Kernel.php').read_text()
insert = "        'role' => \\Spatie\\Permission\\Middleware\\RoleMiddleware::class,\n        'permission' => \\Spatie\\Permission\\Middleware\\PermissionMiddleware::class,\n        'role_or_permission' => \\Spatie\\Permission\\Middleware\\RoleOrPermissionMiddleware::class,\n\n"
marker = "        'verified' => \\Illuminate\\Auth\\Middleware\\EnsureEmailIsVerified::class,\n\n"
if insert.strip() not in current_kernel:
    kernel_old = current_kernel.replace(marker, marker + insert)
else:
    kernel_old = current_kernel
(target / 'Kernel.php').write_text(kernel_old)

# 2. routes/web.php original
web_old = """<?php\n\nuse Illuminate\\Support\\Facades\\Route;\nuse Illuminate\\Http\\Request;\n\nRoute::get('/', function () {\n    return view('welcome');\n});\n\nRoute::get('/dashboard', function (Request $request) {\n    $user = $request->user();\n\n    if ($user->hasRole('SuperAdmin')) {\n        return redirect()->route('admin.dashboard');\n    }\n\n    if ($user->hasRole('InstitutionAdmin')) {\n        return redirect()->route('institution.dashboard');\n    }\n\n    if ($user->hasRole('Student')) {\n        return redirect()->route('student.dashboard');\n    }\n\n    return redirect('/');\n})->middleware(['auth'])->name('dashboard');\n\n/*\n|--------------------------------------------------------------------------\n| Protected dashboards\n|--------------------------------------------------------------------------\n| U+O3O�OrO_U. O\u0015U,U�U,O\u0015O3 U.O\"O\u0015O'O�Oc U,O�U?O\u0015O_US O�US U.O'O\u0015U�U, alias O\"O\u0015U,U�O\u0015O'.\n*/\nRoute::middleware(['auth', 'role:Student'])->group(function () {\n    Route::view('/student/dashboard', 'stub.student')->name('student.dashboard');\n});\n\nRoute::middleware(['auth', 'role:InstitutionAdmin'])->group(function () {\n    Route::view('/institution/dashboard', 'stub.institution')->name('institution.dashboard');\n});\n\nRoute::middleware(['auth', 'role:SuperAdmin'])->group(function () {\n    Route::view('/admin/dashboard', 'stub.admin')->name('admin.dashboard');\n});\n\n// Breeze auth routes\nrequire __DIR__ . '/auth.php';\n\nRoute::get('/profile/edit', function (\\Illuminate\\Http\\Request $request) {\n    $user = $request->user();\n    return view('profile.edit', compact('user'));\n})->name('profile.edit')->middleware('auth');\n\n// Profile update route\nRoute::patch('/profile', function (\\Illuminate\\Http\\Request $request) {\n    // U�U+O\u0015 O�O\u0014O1 U.U+O�U, O�O-O_USO� O\"USO\u0015U+O\u0015O� O\u0015U,U.O3O�OrO_U.\n    // U.O�O\u0015U,:\n    // $request->user()->update($request->all());\n    return redirect()->route('profile.edit')->with('status', 'profile-updated');\n})->name('profile.update')->middleware('auth');\n\n// Profile destroy route\nRoute::delete('/profile', function (\\Illuminate\\Http\\Request $request) {\n    // U�U+O\u0015 O�O\u0014O1 U.U+O�U, O-O�U? O\u0015U,U.O3O�OrO_U. O�U^ O�O1O�USU,U�\n    // U.O�O\u0015U,:\n    // $request->user()->delete();\n    return redirect('/')->with('status', 'profile-deleted');\n})->name('profile.destroy')->middleware('auth');\nRoute::middleware(['auth','role:SuperAdmin|InstitutionAdmin'])->prefix('admin')->name('admin.')->group(function () {\n    Route::resource('institutions', \\App\\Http\\Controllers\\Admin\\InstitutionController::class);\n    Route::post('institutions/{institution}/media', [\\App\\Http\\Controllers\\Admin\\InstitutionController::class, 'mediaStore'])->name('institutions.media.store');\n    Route::delete('institutions/{institution}/media/{media}', [\\App\\Http\\Controllers\\Admin\\InstitutionController::class, 'mediaDestroy'])->name('institutions.media.destroy');\n});\n\nRoute::get('/p/{slug}', [\\App\\Http\\Controllers\\InstitutionPublicController::class, 'show'])->name('institutions.public.show');\nRoute::get('/explore', [\\App\\Http\\Controllers\\InstitutionPublicController::class, 'explore'])->name('institutions.public.explore');\n"""\npath = base / 'routes'
path.mkdir(parents=True, exist_ok=True)
(path / 'web.php').write_text(web_old)

# 3. app/Models/User.php original
user_old = """<?php\n\nnamespace App\\Models;\n\nuse Illuminate\\Database\\Eloquent\\Factories\\HasFactory;\nuse Illuminate\\Database\\Eloquent\\Relations\\HasMany;\nuse Illuminate\\Foundation\\Auth\\User as Authenticatable;\nuse Illuminate\\Notifications\\Notifiable;\nuse Spatie\\Permission\\Traits\\HasRoles;\n\nclass User extends Authenticatable\n{\n    use HasFactory, Notifiable, HasRoles;\n\n    protected $fillable = [\n        'name',\n        'email',\n        'password',\n        'phone',\n    ];\n\n    protected $hidden = [\n        'password',\n        'remember_token',\n    ];\n\n    protected $casts = [\n        'email_verified_at' => 'datetime',\n        'password' => 'hashed',\n    ];\n\n    public function institutionsOwned(): HasMany\n    {\n        return $this->hasMany(\\App\\Models\\Institution::class, 'owner_id');\n    }\n}\n"""\n(path.parent / 'app/Models').mkdir(parents=True, exist_ok=True)
(path.parent / 'app/Models' / 'User.php').write_text(user_old)

# 4. InstitutionController original by patching
inst_dir = path.parent / 'app/Http/Controllers/Admin'
inst_dir.mkdir(parents=True, exist_ok=True)
inst_current = Path('app/Http/Controllers/Admin/InstitutionController.php').read_text()
new_block = "        if (! array_key_exists('owner_id', $data) || $data['owner_id'] === null) {\n            $data['owner_id'] = $request->user()->id;\n        }\n"
old_block = "        if (! $request->user()->hasRole('SuperAdmin')) {\n            $data['owner_id'] = $request->user()->hasRole('InstitutionAdmin') ? $request->user()->id : null;\n        }\n"
inst_old = inst_current.replace(new_block, old_block)
(inst_dir / 'InstitutionController.php').write_text(inst_old)

# 5. InstitutionPolicy original
policy_old = """<?php\n\nnamespace App\\Policies;\n\nuse App\\Models\\Institution;\nuse App\\Models\\User;\n\nclass InstitutionPolicy\n{\n    public function viewAny(?User $user = null): bool\n    {\n        return true;\n    }\n\n    public function view(?User $user, Institution $institution): bool\n    {\n        if ($institution->status === 'published' && $institution->visibility === 'public') {\n            return true;\n        }\n\n        if ($user && ($user->hasRole('SuperAdmin') || $user->hasRole('InstitutionAdmin'))) {\n            if ($user->hasRole('SuperAdmin')) {\n                return true;\n            }\n\n            return $user->id === (int) $institution->owner_id;\n        }\n\n        return false;\n    }\n\n    public function create(User $user): bool\n    {\n        return $user->hasRole('SuperAdmin') || $user->hasRole('InstitutionAdmin');\n    }\n\n    public function update(User $user, Institution $institution): bool\n    {\n        if ($user->hasRole('SuperAdmin')) {\n            return true;\n        }\n\n        return $user->hasRole('InstitutionAdmin') && $user->id === (int) $institution->owner_id;\n    }\n\n    public function delete(User $user, Institution $institution): bool\n    {\n        if ($user->hasRole('SuperAdmin')) {\n            return true;\n        }\n\n        return $user->hasRole('InstitutionAdmin') && $user->id === (int) $institution->owner_id;\n    }\n\n    public function publish(User $user, Institution $institution): bool\n    {\n        return $user->hasRole('SuperAdmin');\n    }\n}\n"""\n(path.parent / 'app/Policies').mkdir(parents=True, exist_ok=True)
(path.parent / 'app/Policies' / 'InstitutionPolicy.php').write_text(policy_old)

# 6. DatabaseSeeder original
db_seeder_old = """<?php\nnamespace Database\\Seeders;\n\nuse Illuminate\\Database\\Seeder;\n\nclass DatabaseSeeder extends Seeder\n{\n    public function run(): void\n    {\n        $this->call([\n            RolesSeeder::class,\n            AdminUserSeeder::class,\n            InstitutionDemoSeeder::class,\n        ]);\n    }\n}\n\n"""\n(path.parent / 'database/seeders').mkdir(parents=True, exist_ok=True)
(path.parent / 'database/seeders' / 'DatabaseSeeder.php').write_text(db_seeder_old)

# 7. AdminUserSeeder original
admin_seeder_old = """<?php\n\nnamespace Database\\Seeders;\n\nuse App\\Models\\User;\nuse Illuminate\\Database\\Seeder;\nuse Illuminate\\Support\\Facades\\Hash;\nuse Illuminate\\Support\\Str;\nuse Spatie\\Permission\\Models\\Role;\n\nclass AdminUserSeeder extends Seeder\n{\n    public function run(): void\n    {\n        $envPassword = env('SEED_SUPERADMIN_PASSWORD');\n        $password = $envPassword ?: Str::password(16);\n\n        $user = User::firstOrCreate(\n            ['email' => 'admin@example.com'],\n            [\n                'name' => 'Super Admin',\n                'password' => Hash::make($password),\n                'email_verified_at' => now(),\n                'phone' => null,\n            ]\n        );\n\n        if (! $user->wasRecentlyCreated) {\n            $user->forceFill([\n                'password' => Hash::make($password),\n            ]);\n\n            if ($user->email_verified_at === null) {\n                $user->email_verified_at = now();\n            }\n\n            $user->save();\n        }\n\n        $role = Role::firstOrCreate([\n            'name' => 'SuperAdmin',\n            'guard_name' => 'web',\n        ]);\n\n        if (! $user->hasRole('SuperAdmin')) {\n            $user->assignRole($role);\n        }\n\n        if (! $envPassword && isset($this->command)) {\n            $this->command->warn("AUTO-GENERATED SuperAdmin password: {$password}");\n            $this->command->warn('Set SEED_SUPERADMIN_PASSWORD in .env and rotate credentials ASAP.');\n        }\n    }\n}\n"""\n(path.parent / 'database/seeders' / 'AdminUserSeeder.php').write_text(admin_seeder_old)

# 8. routes/console.php original
console_old = """<?php\n\nuse Illuminate\\Foundation\\Inspiring;\nuse Illuminate\\Support\\Facades\\Artisan;\n\nArtisan::command('inspire', function () {\n    $this->comment(Inspiring::quote());\n})->purpose('Display an inspiring quote');\n"""\n(path.parent / 'routes').mkdir(parents=True, exist_ok=True)
(path.parent / 'routes' / 'console.php').write_text(console_old)

# 9. Deleted files original contents
permission_config = Path('vendor/spatie/laravel-permission/config/permission.php').read_text()
(path.parent / 'config').mkdir(parents=True, exist_ok=True)
(path.parent / 'config' / 'permission.php').write_text(permission_config)

migrations_dir = path.parent / 'database/migrations'
migrations_dir.mkdir(parents=True, exist_ok=True)
old_permission_migration = """<?php\n\nuse Illuminate\\Database\\Migrations\\Migration;\nuse Illuminate\\Database\\Schema\\Blueprint;\nuse Illuminate\\Support\\Facades\\Schema;\n\nreturn new class extends Migration\n{\n    /**\n     * Run the migrations.\n     */\n    public function up(): void\n    {\n        $teams = config('permission.teams');\n        $tableNames = config('permission.table_names');\n        $columnNames = config('permission.column_names');\n        $pivotRole = $columnNames['role_pivot_key'] ?? 'role_id';\n        $pivotPermission = $columnNames['permission_pivot_key'] ?? 'permission_id';\n\n        throw_if(empty($tableNames), new Exception('Error: config/permission.php not loaded. Run [php artisan config:clear] and try again.'));\n        throw_if($teams && empty($columnNames['team_foreign_key'] ?? null), new Exception('Error: team_foreign_key on config/permission.php not loaded. Run [php artisan config:clear] and try again.'));\n\n        Schema::create($tableNames['permissions'], static function (Blueprint $table) {\n            // $table->engine('InnoDB');\n            $table->bigIncrements('id'); // permission id\n            $table->string('name');       // For MyISAM use string('name', 225); // (or 166 for InnoDB with Redundant/Compact row format)\n            $table->string('guard_name'); // For MyISAM use string('guard_name', 25);\n            $table->timestamps();\n\n            $table->unique(['name', 'guard_name']);\n        });\n\n        Schema::create($tableNames['roles'], static function (Blueprint $table) use ($teams, $columnNames) {\n            // $table->engine('InnoDB');\n            $table->bigIncrements('id'); // role id\n            if ($teams || config('permission.testing')) { // permission.testing is a fix for sqlite testing\n                $table->unsignedBigInteger($columnNames['team_foreign_key'])->nullable();\n                $table->index($columnNames['team_foreign_key'], 'roles_team_foreign_key_index');\n            }\n            $table->string('name');       // For MyISAM use string('name', 225); // (or 166 for InnoDB with Redundant/Compact row format)\n            $table->string('guard_name'); // For MyISAM use string('guard_name', 25);\n            $table->timestamps();\n            if ($teams || config('permission.testing')) {
                $table->unique([$columnNames['team_foreign_key'], 'name', 'guard_name']);
            } else {
                $table->unique(['name', 'guard_name']);
            }
        });

        Schema::create($tableNames['model_has_permissions'], static function (Blueprint $table) use ($tableNames, $columnNames, $pivotPermission, $teams) {
            $table->unsignedBigInteger($pivotPermission);

            $table->string('model_type');
            $table->unsignedBigInteger($columnNames['model_morph_key']);
            $table->index([$columnNames['model_morph_key'], 'model_type'], 'model_has_permissions_model_id_model_type_index');

            $table->foreign($pivotPermission)
                ->references('id') // permission id
                ->on($tableNames['permissions'])
                ->onDelete('cascade');
            if ($teams) {
                $table->unsignedBigInteger($columnNames['team_foreign_key']);
                $table->index($columnNames['team_foreign_key'], 'model_has_permissions_team_foreign_key_index');

                $table->primary([$columnNames['team_foreign_key'], $pivotPermission, $columnNames['model_morph_key'], 'model_type'],
                    'model_has_permissions_permission_model_type_primary');
            } else {
                $table->primary([$pivotPermission, $columnNames['model_morph_key'], 'model_type'],
                    'model_has_permissions_permission_model_type_primary');
            }

        });

        Schema::create($tableNames['model_has_roles'], static function (Blueprint $table) use ($tableNames, $columnNames, $pivotRole, $teams) {
            $table->unsignedBigInteger($pivotRole);

            $table->string('model_type');
            $table->unsignedBigInteger($columnNames['model_morph_key']);
            $table->index([$columnNames['model_morph_key'], 'model_type'], 'model_has_roles_model_id_model_type_index');

            $table->foreign($pivotRole)
                ->references('id') // role id
                ->on($tableNames['roles'])
                ->onDelete('cascade');
            if ($teams) {
                $table->unsignedBigInteger($columnNames['team_foreign_key']);
                $table->index($columnNames['team_foreign_key'], 'model_has_roles_team_foreign_key_index');

                $table->primary([$columnNames['team_foreign_key'], $pivotRole, $columnNames['model_morph_key'], 'model_type'],
                    'model_has_roles_role_model_type_primary');
            } else {
                $table->primary([$pivotRole, $columnNames['model_morph_key'], 'model_type'],
                    'model_has_roles_role_model_type_primary');
            }
        });

        Schema::create($tableNames['role_has_permissions'], static function (Blueprint $table) use ($tableNames, $pivotRole, $pivotPermission) {
            $table->unsignedBigInteger($pivotPermission);
            $table->unsignedBigInteger($pivotRole);

            $table->foreign($pivotPermission)
                ->references('id') // permission id
                ->on($tableNames['permissions'])
                ->onDelete('cascade');

            $table->foreign($pivotRole)
                ->references('id') // role id
                ->on($tableNames['roles'])
                ->onDelete('cascade');

            $table->primary([$pivotPermission, $pivotRole], 'role_has_permissions_permission_id_role_id_primary');
        });

        app('cache')
            ->store(config('permission.cache.store') != 'default' ? config('permission.cache.store') : null)
            ->forget(config('permission.cache.key'));
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tableNames = config('permission.table_names');

        if (empty($tableNames)) {
            throw new \Exception('Error: config/permission.php not found and defaults could not be merged. Please publish the package configuration before proceeding, or drop the tables manually.');
        }

        Schema::drop($tableNames['role_has_permissions']);
        Schema::drop($tableNames['model_has_roles']);
        Schema::drop($tableNames['model_has_permissions']);
        Schema::drop($tableNames['roles']);
        Schema::drop($tableNames['permissions']);
    }
};
"""
(migrations_dir / '2025_09_18_214508_create_permission_tables.php').write_text(old_permission_migration)

roles_seeder_old = """<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'SuperAdmin']);
        Role::firstOrCreate(['name' => 'InstitutionAdmin']);
        Role::firstOrCreate(['name' => 'Student']);
    }
}
"""
(path.parent / 'database/seeders' / 'RolesSeeder.php').write_text(roles_seeder_old)

from pathlib import Path

base = Path('tmp/originals')

# 1. Kernel original
kernel_new = Path('app/Http/Kernel.php').read_text(encoding='utf-8')
marker = "        'verified' => \\Illuminate\\Auth\\Middleware\\EnsureEmailIsVerified::class,\n\n"
alias_block = "        'role' => \\Spatie\\Permission\\Middleware\\RoleMiddleware::class,\n        'permission' => \\Spatie\\Permission\\Middleware\\PermissionMiddleware::class,\n        'role_or_permission' => \\Spatie\\Permission\\Middleware\\RoleOrPermissionMiddleware::class,\n\n"
if alias_block in kernel_new:
    kernel_old = kernel_new
else:
    kernel_old = kernel_new.replace(marker, marker + alias_block)
(kernel_path := base / 'app/Http').mkdir(parents=True, exist_ok=True)
(kernel_path / 'Kernel.php').write_text(kernel_old, encoding='utf-8')

# 2. routes/web.php original
web_new = Path('routes/web.php').read_text(encoding='utf-8')
web_old = web_new
if "use Illuminate\\Http\\Request;" not in web_old:
    web_old = web_old.replace("use Illuminate\\Support\\Facades\\Route;\n\n", "use Illuminate\\Support\\Facades\\Route;\nuse Illuminate\\Http\\Request;\n\n")
if "role:Student" not in web_old:
    web_old = web_old.replace("Route::middleware(['auth'])->group(function () {\n    Route::view('/student/dashboard', 'stub.student')->name('student.dashboard');\n});\n\n", "Route::middleware(['auth', 'role:Student'])->group(function () {\n    Route::view('/student/dashboard', 'stub.student')->name('student.dashboard');\n});\n\n")
if "role:InstitutionAdmin" not in web_old:
    web_old = web_old.replace("Route::middleware(['auth'])->group(function () {\n    Route::view('/institution/dashboard', 'stub.institution')->name('institution.dashboard');\n});\n\n", "Route::middleware(['auth', 'role:InstitutionAdmin'])->group(function () {\n    Route::view('/institution/dashboard', 'stub.institution')->name('institution.dashboard');\n});\n\n")
if "role:SuperAdmin'])->group" not in web_old:
    web_old = web_old.replace("Route::middleware(['auth'])->group(function () {\n    Route::view('/admin/dashboard', 'stub.admin')->name('admin.dashboard');\n});\n\n", "Route::middleware(['auth', 'role:SuperAdmin'])->group(function () {\n    Route::view('/admin/dashboard', 'stub.admin')->name('admin.dashboard');\n});\n\n")
if "role:SuperAdmin|InstitutionAdmin" not in web_old:
    web_old = web_old.replace("Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {\n", "Route::middleware(['auth','role:SuperAdmin|InstitutionAdmin'])->prefix('admin')->name('admin.')->group(function () {\n")
if "hasRole('SuperAdmin')" not in web_old:
    web_old = web_old.replace("Route::get('/dashboard', function () {\n    return redirect()->route('admin.dashboard');\n})->middleware(['auth'])->name('dashboard');\n\n", "Route::get('/dashboard', function (Request $request) {\n    $user = $request->user();\n\n    if ($user->hasRole('SuperAdmin')) {\n        return redirect()->route('admin.dashboard');\n    }\n\n    if ($user->hasRole('InstitutionAdmin')) {\n        return redirect()->route('institution.dashboard');\n    }\n\n    if ($user->hasRole('Student')) {\n        return redirect()->route('student.dashboard');\n    }\n\n    return redirect('/');\n})->middleware(['auth'])->name('dashboard');\n\n")
(web_path := base / 'routes').mkdir(parents=True, exist_ok=True)
(web_path / 'web.php').write_text(web_old, encoding='utf-8')

# 3. User model original
user_new = Path('app/Models/User.php').read_text(encoding='utf-8')
user_old = user_new
if 'HasRoles' not in user_new:
    user_old = user_new.replace('use Illuminate\\Notifications\\Notifiable;\n\nclass User', 'use Illuminate\\Notifications\\Notifiable;\nuse Spatie\\Permission\\Traits\\HasRoles;\n\nclass User')
    user_old = user_old.replace('use HasFactory, Notifiable;', 'use HasFactory, Notifiable, HasRoles;')
(user_path := base / 'app/Models').mkdir(parents=True, exist_ok=True)
(user_path / 'User.php').write_text(user_old, encoding='utf-8')

# 4. InstitutionController original
inst_new = Path('app/Http/Controllers/Admin/InstitutionController.php').read_text(encoding='utf-8')
inst_old = inst_new.replace("        if (! array_key_exists('owner_id', $data) || $data['owner_id'] === null) {\n            $data['owner_id'] = $request->user()->id;\n        }\n", "        if (! $request->user()->hasRole('SuperAdmin')) {\n            $data['owner_id'] = $request->user()->hasRole('InstitutionAdmin') ? $request->user()->id : null;\n        }\n")
(inst_path := base / 'app/Http/Controllers/Admin').mkdir(parents=True, exist_ok=True)
(inst_path / 'InstitutionController.php').write_text(inst_old, encoding='utf-8')

# 5. InstitutionPolicy original
policy_old = """<?php

namespace App\\Policies;

use App\\Models\\Institution;
use App\\Models\\User;

class InstitutionPolicy
{
    public function viewAny(?User $user = null): bool
    {
        return true;
    }

    public function view(?User $user, Institution $institution): bool
    {
        if ($institution->status === 'published' && $institution->visibility === 'public') {
            return true;
        }

        if ($user && ($user->hasRole('SuperAdmin') || $user->hasRole('InstitutionAdmin'))) {
            if ($user->hasRole('SuperAdmin')) {
                return true;
            }

            return $user->id === (int) $institution->owner_id;
        }

        return false;
    }

    public function create(User $user): bool
    {
        return $user->hasRole('SuperAdmin') || $user->hasRole('InstitutionAdmin');
    }

    public function update(User $user, Institution $institution): bool
    {
        if ($user->hasRole('SuperAdmin')) {
            return true;
        }

        return $user->hasRole('InstitutionAdmin') && $user->id === (int) $institution->owner_id;
    }

    public function delete(User $user, Institution $institution): bool
    {
        if ($user->hasRole('SuperAdmin')) {
            return true;
        }

        return $user->hasRole('InstitutionAdmin') && $user->id === (int) $institution->owner_id;
    }

    public function publish(User $user, Institution $institution): bool
    {
        return $user->hasRole('SuperAdmin');
    }
}
"""
(policy_path := base / 'app/Policies').mkdir(parents=True, exist_ok=True)
(policy_path / 'InstitutionPolicy.php').write_text(policy_old, encoding='utf-8')

# 6. DatabaseSeeder original
seed_old = """<?php
namespace Database\\Seeders;

use Illuminate\\Database\\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolesSeeder::class,
            AdminUserSeeder::class,
            InstitutionDemoSeeder::class,
        ]);
    }
}

"""
(seed_path := base / 'database/seeders').mkdir(parents=True, exist_ok=True)
(seed_path / 'DatabaseSeeder.php').write_text(seed_old, encoding='utf-8')

# 7. AdminUserSeeder original
admin_old = """<?php

namespace Database\\Seeders;

use App\\Models\\User;
use Illuminate\\Database\\Seeder;
use Illuminate\\Support\\Facades\\Hash;
use Illuminate\\Support\\Str;
use Spatie\\Permission\\Models\\Role;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $envPassword = env('SEED_SUPERADMIN_PASSWORD');
        $password = $envPassword ?: Str::password(16);

        $user = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make($password),
                'email_verified_at' => now(),
                'phone' => null,
            ]
        );

        if (! $user->wasRecentlyCreated) {
            $user->forceFill([
                'password' => Hash::make($password),
            ]);

            if ($user->email_verified_at === null) {
                $user->email_verified_at = now();
            }

            $user->save();
        }

        $role = Role::firstOrCreate([
            'name' => 'SuperAdmin',
            'guard_name' => 'web',
        ]);

        if (! $user->hasRole('SuperAdmin')) {
            $user->assignRole($role);
        }

        if (! $envPassword && isset($this->command)) {
            $this->command->warn("AUTO-GENERATED SuperAdmin password: {$password}");
            $this->command->warn('Set SEED_SUPERADMIN_PASSWORD in .env and rotate credentials ASAP.');
        }
    }
}
"""
(admin_path := base / 'database/seeders').mkdir(parents=True, exist_ok=True)
(admin_path / 'AdminUserSeeder.php').write_text(admin_old, encoding='utf-8')

# 8. routes/console.php original
console_old = """<?php

use Illuminate\\Foundation\\Inspiring;
use Illuminate\\Support\\Facades\\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
"""
(console_path := base / 'routes').mkdir(parents=True, exist_ok=True)
(console_path / 'console.php').write_text(console_old, encoding='utf-8')

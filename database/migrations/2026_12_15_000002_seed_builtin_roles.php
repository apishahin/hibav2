<?php

use App\Models\Role;
use App\Support\Permissions;
use Illuminate\Database\Migrations\Migration;

/**
 * ধাপ A8 — the four roles the app already had, written down as data.
 *
 * This is a data migration on purpose: the panel must open with the roles that already exist, and
 * the permissions written here are exactly what each role could do before this screen. An existing
 * admin loses nothing by installing this step.
 */
return new class extends Migration
{
    public function up(): void
    {
        foreach (Role::BUILTIN as $name => [$bn, $en, $desc]) {
            Role::query()->updateOrCreate(
                ['name' => $name],
                [
                    'label_bn' => $bn,
                    'label_en' => $en,
                    'description' => $desc,
                    'permissions' => Role::builtinPermissions($name),
                    'is_builtin' => true,
                ],
            );
        }
    }

    public function down(): void
    {
        // The rows describe roles the app's own columns already use; removing them would leave
        // every user with a role name that no screen can explain.
    }
};

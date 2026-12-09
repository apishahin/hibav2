<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * ধাপ A8 — roles a super admin invents, and what each one may do.
 *
 * `users.role` stays a string (it already holds member/mediator/admin/super_admin), so this table
 * adds meaning to a value rather than replacing the column: a role row is the *permission list* for
 * a role name. `is_builtin` marks the four roles the app already has, which cannot be deleted —
 * a panel where the last administrator can delete their own role is a panel you cannot get back into.
 *
 * `token` is a random secret used for one thing: the "assign a link" flow, where a super admin
 * sends a signed URL that makes a given account that role once, and expires. It is not a password.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name', 40)->unique();          // the value stored in users.role
            $table->string('label_bn', 80);
            $table->string('label_en', 80);
            $table->text('description')->nullable();
            $table->json('permissions');                   // ["homepage", "announcements", ...]
            $table->boolean('is_builtin')->default(false); // admin / steward / mediator / member
            $table->string('token', 64)->nullable()->unique(); // the assign-by-link secret
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};

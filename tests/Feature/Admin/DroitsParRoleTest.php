<?php

namespace Tests\Feature\Admin;

use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Tests\AdminTestCase;

/**
 * Les permissions en base passent par le paquet socle (Gate::before), plus par le
 * middleware AuthGates. Une vraie route protégée par `Gate::denies('audit_log_access')`.
 */
class DroitsParRoleTest extends AdminTestCase
{
    private function membre(array $permissions): User
    {
        $role = Role::create(['title' => 'Gestion']);
        foreach ($permissions as $titre) {
            $role->permissions()->attach(Permission::create(['title' => $titre]));
        }
        $user = User::factory()->create();
        $user->roles()->attach($role);

        return $user;
    }

    public function test_un_role_qui_donne_la_permission_ouvre_la_page(): void
    {
        $this->actingAs($this->membre(['audit_log_access']))
            ->get(route('audit-logs.index'))
            ->assertOk();
    }

    public function test_sans_la_permission_la_page_est_refusee(): void
    {
        Permission::create(['title' => 'audit_log_access']);

        $this->actingAs($this->membre(['contact_company_access']))
            ->get(route('audit-logs.index'))
            ->assertForbidden();
    }

    public function test_le_role_admin_fait_l_administrateur(): void
    {
        $admin = User::factory()->create();
        $admin->roles()->attach(Role::create(['title' => 'Admin']));

        $this->assertTrue($admin->is_admin);
        $this->assertSame([$admin->id], User::admins()->pluck('id')->all());
    }
}

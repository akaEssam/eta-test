<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AddCompanyPermissions extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $permsArr = ['manage company', 'create company', 'edit company', 'delete company'];
        $role = Role::findByName('company');
        foreach ($permsArr as $perm) {
            $permission = Permission::create([
                'name' => $perm,
                'guard_name' => 'web'
            ]);

            $role->givePermissionTo($permission);
        }

        Artisan::call('optimize:clear');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}

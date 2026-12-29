<?php

namespace App\Modules\Identity\Actions;

use App\Models\User;
use App\Modules\Identity\Models\Role;
use Illuminate\Support\Facades\DB;

class CreateStaff
{
    /**
     * Create a staff member in the owner's business.
     *
     * @param  array{name: string, email: string, password: string, role: string}  $data
     */
    public function handle(User $owner, array $data): User
    {
        return DB::transaction(function () use ($owner, $data): User {
            $staff = $owner->business->users()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);

            $staff->roles()->attach(Role::where('name', $data['role'])->firstOrFail());

            return $staff;
        });
    }
}

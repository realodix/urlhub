<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Rules\UserRules;
use App\Settings\GeneralSettings;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    /**
     * Validate and create a newly registered user.
     *
     * @return User \App\Models\User
     */
    public function create(array $input): User
    {
        abort_unless(app(GeneralSettings::class)->public_registration, 403);

        Validator::make($input, [
            'name' => ['required', ...UserRules::name()],
            'email' => ['required', ...UserRules::email()],
            'password' => ['required', ...UserRules::passwordWithConfirm()],
        ])->validate();

        return User::create([
            'name' => $input['name'],
            'email' => strtolower($input['email']),
            'password' => $input['password'],
        ]);
    }
}

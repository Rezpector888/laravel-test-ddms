<?php

namespace App\Providers;

use Illuminate\Auth\GenericUser;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use SensitiveParameter;

class ConfiguredUserProvider implements UserProvider
{
    /**
     * @param  array<string, array{name: string, role: string, password: string}>  $users
     */
    public function __construct(private readonly array $users) {}

    public function retrieveById(mixed $identifier): ?GenericUser
    {
        if (! is_string($identifier) || ! isset($this->users[$identifier])) {
            return null;
        }

        return new GenericUser($this->users[$identifier] + [
            'id' => $identifier,
            'email' => $identifier,
            'remember_token' => null,
        ]);
    }

    public function retrieveByCredentials(#[SensitiveParameter] array $credentials): ?GenericUser
    {
        $email = $credentials['email'] ?? null;

        return is_string($email) ? $this->retrieveById(Str::lower($email)) : null;
    }

    public function validateCredentials(Authenticatable $user, #[SensitiveParameter] array $credentials): bool
    {
        $password = $credentials['password'] ?? null;

        return is_string($password) && Hash::check($password, $user->getAuthPassword());
    }

    /**
     * Configured accounts use session-only authentication.
     */
    public function retrieveByToken(mixed $identifier, #[SensitiveParameter] mixed $token): ?GenericUser
    {
        return null;
    }

    public function updateRememberToken(Authenticatable $user, #[SensitiveParameter] mixed $token): void {}

    /**
     * Update the hash in configuration when changing a demo password.
     */
    public function rehashPasswordIfRequired(Authenticatable $user, #[SensitiveParameter] array $credentials, bool $force = false): void {}
}

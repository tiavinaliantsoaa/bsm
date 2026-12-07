<?php

namespace App\Auth;

use App\Repositories\AdminRepository;
use Illuminate\Auth\GenericUser;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Contracts\Hashing\Hasher;

class NoSqlAdminProvider implements UserProvider
{
    public function __construct(
        private readonly AdminRepository $admins,
        private readonly Hasher $hasher,
    ) {}

    public function retrieveById($identifier): ?Authenticatable
    {
        if (! is_numeric($identifier)) {
            return null;
        }

        return $this->toUser($this->admins->find((int) $identifier));
    }

    public function retrieveByToken($identifier, #[\SensitiveParameter] $token): ?Authenticatable
    {
        $user = $this->retrieveById($identifier);
        $stored = $user?->getRememberToken();

        return $stored && hash_equals($stored, (string) $token) ? $user : null;
    }

    public function updateRememberToken(Authenticatable $user, #[\SensitiveParameter] $token): void
    {
        $this->admins->update((int) $user->getAuthIdentifier(), ['remember_token' => $token]);
    }

    public function retrieveByCredentials(#[\SensitiveParameter] array $credentials): ?Authenticatable
    {
        $email = $credentials['email'] ?? null;

        return is_string($email) ? $this->toUser($this->admins->findByEmail($email)) : null;
    }

    public function validateCredentials(Authenticatable $user, #[\SensitiveParameter] array $credentials): bool
    {
        $plain = $credentials['password'] ?? null;

        return is_string($plain) && $this->hasher->check($plain, $user->getAuthPassword());
    }

    public function rehashPasswordIfRequired(Authenticatable $user, #[\SensitiveParameter] array $credentials, bool $force = false): void
    {
        if (! $force && ! $this->hasher->needsRehash($user->getAuthPassword())) {
            return;
        }

        $this->admins->updatePassword((int) $user->getAuthIdentifier(), (string) $credentials['password']);
    }

    /**
     * @param  array<string, mixed>|null  $doc
     */
    private function toUser(?array $doc): ?GenericUser
    {
        if (! $doc) {
            return null;
        }

        return new GenericUser([
            'id' => (int) $doc['_id'],
            'name' => (string) ($doc['name'] ?? ''),
            'email' => (string) $doc['email'],
            'password' => (string) $doc['password'],
            'remember_token' => $doc['remember_token'] ?? null,
        ]);
    }
}

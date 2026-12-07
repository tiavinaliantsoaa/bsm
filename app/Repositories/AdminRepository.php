<?php

namespace App\Repositories;

use App\Support\NoSql\StoreFactory;
use Illuminate\Support\Facades\Hash;
use SleekDB\Store;

class AdminRepository
{
    private Store $admins;

    public function __construct(StoreFactory $stores)
    {
        $this->admins = $stores->make('admins');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function all(): array
    {
        return $this->admins->findAll(['email' => 'asc']);
    }

    public function count(): int
    {
        return $this->admins->count();
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        return $this->admins->findById($id);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findByEmail(string $email): ?array
    {
        return $this->admins->findOneBy(['email', '=', $this->normalizeEmail($email)]);
    }

    /**
     * @return array<string, mixed>
     */
    public function create(string $name, string $email, #[\SensitiveParameter] string $password): array
    {
        $now = now()->toIso8601String();

        return $this->admins->insert([
            'name' => trim($name),
            'email' => $this->normalizeEmail($email),
            'password' => Hash::make($password),
            'remember_token' => null,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function update(int $id, array $attributes): bool
    {
        return $this->admins->updateById($id, [
            ...$attributes,
            'updated_at' => now()->toIso8601String(),
        ]) !== false;
    }

    public function updatePassword(int $id, #[\SensitiveParameter] string $password): bool
    {
        return $this->update($id, ['password' => Hash::make($password)]);
    }

    public function delete(int $id): bool
    {
        return $this->admins->deleteById($id);
    }

    public function normalizeEmail(string $email): string
    {
        return mb_strtolower(trim($email));
    }
}

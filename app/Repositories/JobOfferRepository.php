<?php

namespace App\Repositories;

use App\Data\SiteData;
use App\Support\NoSql\StoreFactory;
use Illuminate\Support\Str;
use SleekDB\Store;

class JobOfferRepository
{
    private Store $jobs;

    private Store $meta;

    public function __construct(StoreFactory $stores)
    {
        $this->jobs = $stores->make('job_offers');
        $this->meta = $stores->make('meta');
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function all(): array
    {
        $this->seedDefaultsOnce();

        return array_map(
            fn (array $doc) => $this->present($doc),
            $this->jobs->findAll(['position' => 'asc', '_id' => 'asc']),
        );
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function open(): array
    {
        return array_values(array_filter($this->all(), fn (array $job) => $job['open']));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(int $id): ?array
    {
        $doc = $this->jobs->findById($id);

        return $doc ? $this->present($doc) : null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findOpenBySlug(string $slug): ?array
    {
        $this->seedDefaultsOnce();

        $doc = $this->jobs->findOneBy([['slug', '=', $slug], ['open', '=', true]]);

        return $doc ? $this->present($doc) : null;
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    public function create(array $attributes): array
    {
        $now = now()->toIso8601String();

        $doc = $this->jobs->insert([
            ...$this->normalize($attributes),
            'slug' => $this->uniqueSlug($attributes['title']),
            'position' => $this->jobs->count() + 1,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        return $this->present($doc);
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    public function update(int $id, array $attributes): bool
    {
        $current = $this->jobs->findById($id);
        if (! $current) {
            return false;
        }

        return $this->jobs->update([
            ...$current,
            ...$this->normalize($attributes),
            '_id' => $id,
            'updated_at' => now()->toIso8601String(),
        ]);
    }

    public function setOpen(int $id, bool $open): bool
    {
        return $this->jobs->updateById($id, [
            'open' => $open,
            'updated_at' => now()->toIso8601String(),
        ]) !== false;
    }

    public function delete(int $id): bool
    {
        return $this->jobs->deleteById($id);
    }

    /**
     * Imports the offers that were hard-coded in SiteData, exactly once.
     * The marker prevents deleted offers from coming back.
     */
    public function seedDefaultsOnce(): void
    {
        if ($this->meta->findOneBy(['key', '=', 'job_offers_seeded'])) {
            return;
        }

        $now = now()->toIso8601String();
        foreach (SiteData::defaultJobs() as $i => $job) {
            $this->jobs->insert([
                ...$this->normalize($job),
                'slug' => $job['slug'],
                'position' => $i + 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        $this->meta->insert(['key' => 'job_offers_seeded', 'at' => $now]);
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array<string, mixed>
     */
    private function normalize(array $attributes): array
    {
        return [
            'title' => trim((string) $attributes['title']),
            'pole' => trim((string) $attributes['pole']),
            'contract' => trim((string) $attributes['contract']),
            'schedule' => trim((string) $attributes['schedule']),
            'location' => trim((string) $attributes['location']),
            'lead' => trim((string) $attributes['lead']),
            'missions' => $this->lines($attributes['missions'] ?? []),
            'profile' => $this->lines($attributes['profile'] ?? []),
            'open' => (bool) ($attributes['open'] ?? false),
        ];
    }

    /**
     * @param  array<int, string>|string  $value
     * @return array<int, string>
     */
    private function lines(array|string $value): array
    {
        $lines = is_array($value) ? $value : preg_split('/\R/u', $value);

        return array_values(array_filter(array_map('trim', $lines), fn ($l) => $l !== ''));
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'offre';
        $slug = $base;

        for ($i = 2; $this->jobs->findOneBy(['slug', '=', $slug]); $i++) {
            $slug = "{$base}-{$i}";
        }

        return $slug;
    }

    /**
     * @param  array<string, mixed>  $doc
     * @return array<string, mixed>
     */
    private function present(array $doc): array
    {
        return [
            'id' => (int) $doc['_id'],
            'slug' => (string) $doc['slug'],
            'title' => (string) $doc['title'],
            'pole' => (string) ($doc['pole'] ?? ''),
            'contract' => (string) ($doc['contract'] ?? ''),
            'schedule' => (string) ($doc['schedule'] ?? ''),
            'location' => (string) ($doc['location'] ?? ''),
            'lead' => (string) ($doc['lead'] ?? ''),
            'missions' => (array) ($doc['missions'] ?? []),
            'profile' => (array) ($doc['profile'] ?? []),
            'open' => (bool) ($doc['open'] ?? false),
            'updated_at' => $doc['updated_at'] ?? null,
        ];
    }
}

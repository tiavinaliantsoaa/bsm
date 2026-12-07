<?php

namespace App\Support\NoSql;

use SleekDB\Store;

class StoreFactory
{
    public function __construct(private readonly string $path) {}

    public function make(string $name): Store
    {
        return new Store($name, $this->path, [
            'auto_cache' => false,
            'timeout' => false,
            'folder_permissions' => 0750,
        ]);
    }
}

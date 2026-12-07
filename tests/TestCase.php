<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\File;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $path = (string) config('nosql.path');
        config(['nosql.path' => str_starts_with($path, '/') ? $path : base_path($path)]);
        File::deleteDirectory(config('nosql.path'));
    }
}

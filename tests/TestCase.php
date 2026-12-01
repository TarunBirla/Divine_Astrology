<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Config;

abstract class TestCase extends BaseTestCase
{
    use CreatesApplication;

    protected string $testInstallLockPath;

    protected function setUp(): void
    {
        parent::setUp();

        $this->testInstallLockPath = storage_path('framework/testing_installed.lock');
        @unlink($this->testInstallLockPath);
        Config::set('divine.installation.lock_file', $this->testInstallLockPath);
    }

    protected function tearDown(): void
    {
        @unlink($this->testInstallLockPath);
        parent::tearDown();
    }
}

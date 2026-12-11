<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Feature tests assert behaviour, not compiled assets; without this
        // every view-rendering test needs a Vite build manifest present.
        $this->withoutVite();
    }
}

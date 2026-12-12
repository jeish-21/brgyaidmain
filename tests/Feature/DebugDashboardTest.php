<?php

namespace Tests\Feature;

use Tests\TestCase;

class DebugDashboardTest extends TestCase
{
    public function test_debug_dashboard_is_not_exposed(): void
    {
        $this->get('/debug')->assertNotFound();
    }
}

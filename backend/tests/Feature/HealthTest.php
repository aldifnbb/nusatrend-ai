<?php

namespace Tests\Feature;

use Tests\TestCase;

class HealthTest extends TestCase
{
    public function test_health_and_api_metadata_are_public(): void
    {
        $this->get('/up')->assertOk();
        $this->getJson('/')->assertOk()->assertJsonPath('api', '/api/v1');
    }
}

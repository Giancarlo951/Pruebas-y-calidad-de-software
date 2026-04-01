<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    #[Test]
    public function holaMundo(): void
    {
        $response = $this->get('/api/hello-world');

        $response->assertJson([
            'msg' => 'Hello, World!'
        ]);
    }
}
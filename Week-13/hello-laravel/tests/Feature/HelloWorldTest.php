<?php

namespace Tests\Feature;

use Tests\TestCase;

class HelloWorldTest extends TestCase
{
    public function test_hello_route_renders_hello_world(): void
    {
        $this->get('/hello')
            ->assertOk()
            ->assertViewIs('hello')
            ->assertSee('Hello, World!');
    }

    public function test_hello_with_name_greets_and_escapes(): void
    {
        $this->get('/hello/Bramantya')->assertOk()->assertSee('Hello, Bramantya!');
        // Hanya huruf, spasi, dan tanda hubung yang diterima; selain itu 404
        $this->get('/hello/<script>')->assertNotFound();
    }

    public function test_plain_text_route(): void
    {
        $this->get('/hello-text')->assertOk()->assertContent('Hello, World!');
    }

    public function test_unknown_route_is_404(): void
    {
        $this->get('/halo-dunia')->assertNotFound();
    }
}

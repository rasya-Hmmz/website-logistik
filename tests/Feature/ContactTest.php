<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_stores_message_in_database(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Rasya Vikri',
            'company' => 'PT Contoh Indonesia',
            'email' => 'rasya@example.com',
            'phone' => '+62 812 3456 7890',
            'service' => 'express',
            'message' => 'Saya ingin bertanya tentang layanan pengiriman.',
        ]);

        $response->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Rasya Vikri',
            'email' => 'rasya@example.com',
            'service' => 'express',
        ]);
    }

    public function test_contact_form_validates_required_fields(): void
    {
        $response = $this->from('/contact')->post('/contact', [
            'name' => '',
            'email' => 'bukan-email',
            'message' => '',
        ]);

        $response->assertRedirect('/contact')
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }
}

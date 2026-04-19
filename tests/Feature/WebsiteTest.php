<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Website;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_login()
    {
        $response = $this->postJson('/api/auth/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['token', 'user']);

        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure(['token', 'user']);
    }

    public function test_user_can_generate_website_within_limit()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        // Generate 5 websites
        for ($i = 0; $i < 5; $i++) {
            $response = $this->withHeader('Authorization', "Bearer $token")
                ->postJson('/api/websites', [
                    'business_name' => "Business $i",
                    'business_type' => 'tech',
                    'description' => 'A very cool tech business with a long description to pass validation.',
                ]);

            $response->assertStatus(201);
        }

        // 6th attempt should fail
        $response = $this->withHeader('Authorization', "Bearer $token")
            ->postJson('/api/websites', [
                'business_name' => 'Business 6',
                'business_type' => 'tech',
                'description' => 'A very cool tech business with a long description to pass validation.',
            ]);

        $response->assertStatus(429)
            ->assertJson(['message' => 'Daily AI generation limit of 5 reached. Try again tomorrow.']);
    }

    public function test_user_can_crud_websites()
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $website = Website::create([
            'user_id' => $user->id,
            'business_name' => 'My Business',
            'business_type' => 'Retail',
            'description' => 'Some description here for retail business.',
            'website_title' => 'Title',
            'tagline' => 'Tagline',
            'about_section' => 'About',
            'services' => ['Service 1'],
        ]);

        // Index
        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson('/api/websites');
        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');

        // Show
        $response = $this->withHeader('Authorization', "Bearer $token")
            ->getJson("/api/websites/{$website->id}");
        $response->assertStatus(200)
            ->assertJsonPath('data.business_name', 'My Business');

        // Update
        $response = $this->withHeader('Authorization', "Bearer $token")
            ->putJson("/api/websites/{$website->id}", [
                'business_name' => 'Updated Business',
                'business_type' => 'Retail',
                'description' => 'New description here for retail business.',
            ]);
        $response->assertStatus(200)
            ->assertJsonPath('data.business_name', 'Updated Business');

        // Delete
        $response = $this->withHeader('Authorization', "Bearer $token")
            ->deleteJson("/api/websites/{$website->id}");
        $response->assertStatus(200);
        $this->assertDatabaseMissing('websites', ['id' => $website->id]);
    }
}

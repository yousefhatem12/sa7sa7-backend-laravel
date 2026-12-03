<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ProfileUserApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_user_endpoints_require_authentication(): void
    {
        $this->getJson('/api/profile-user')->assertUnauthorized();
        $this->postJson('/api/profile-user', ['name' => 'Test'])->assertUnauthorized();
        $this->putJson('/api/profile-user', ['name' => 'Test'])->assertUnauthorized();
        $this->deleteJson('/api/profile-user/photo')->assertUnauthorized();
    }

    public function test_authenticated_user_can_view_and_update_profile_with_photo(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'name' => 'أحمد علي',
            'email' => 'ahmed.profile@example.com',
            'phone' => '01012345678',
            'city' => 'القاهرة',
            'country' => 'مصر',
        ]);

        Sanctum::actingAs($user);

        $this->getJson('/api/profile-user')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.id', $user->id)
            ->assertJsonPath('data.photo', null)
            ->assertJsonPath('data.name', 'أحمد علي')
            ->assertJsonPath('data.email', 'ahmed.profile@example.com')
            ->assertJsonPath('data.phone', '01012345678')
            ->assertJsonPath('data.city', 'القاهرة')
            ->assertJsonPath('data.country', 'مصر')
            ->assertJsonMissingPath('data.password')
            ->assertJsonMissingPath('data.otp_code');

        $firstPhoto = UploadedFile::fake()->image('avatar-one.jpg', 200, 200);

        $updateResponse = $this->post('/api/profile-user', [
            'name' => 'أحمد علي حسن',
            'email' => 'ahmed.updated@example.com',
            'phone' => '01099887766',
            'city' => 'الإسكندرية',
            'country' => 'مصر',
            'photo' => $firstPhoto,
        ], ['Accept' => 'application/json']);

        $updateResponse->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.name', 'أحمد علي حسن')
            ->assertJsonPath('data.email', 'ahmed.updated@example.com')
            ->assertJsonPath('data.phone', '01099887766')
            ->assertJsonPath('data.city', 'الإسكندرية')
            ->assertJsonPath('data.country', 'مصر');

        $user->refresh();
        $firstStoredPath = $user->photo;
        $this->assertNotNull($firstStoredPath);
        Storage::disk('public')->assertExists($firstStoredPath);
        $this->assertStringEndsWith('/storage/' . $firstStoredPath, (string) $updateResponse->json('data.photo'));

        // Replacing photo removes the old file
        $secondPhoto = UploadedFile::fake()->image('avatar-two.png', 200, 200);
        $this->post('/api/profile-user', [
            'photo' => $secondPhoto,
        ], ['Accept' => 'application/json'])->assertOk();

        $user->refresh();
        $secondStoredPath = $user->photo;
        $this->assertNotNull($secondStoredPath);
        $this->assertNotSame($firstStoredPath, $secondStoredPath);
        Storage::disk('public')->assertMissing($firstStoredPath);
        Storage::disk('public')->assertExists($secondStoredPath);

        // Deleting photo resets photo to null and deletes file
        $this->deleteJson('/api/profile-user/photo')
            ->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.photo', null);

        $user->refresh();
        $this->assertNull($user->photo);
        Storage::disk('public')->assertMissing($secondStoredPath);
    }

    public function test_profile_user_update_supports_put_patch_and_validates_unique_email(): void
    {
        $otherUser = User::factory()->create([
            'email' => 'taken@example.com',
        ]);

        $user = User::factory()->create([
            'name' => 'مستخدم حالي',
            'email' => 'current@example.com',
        ]);

        Sanctum::actingAs($user);

        // Reject duplicate email belonging to another user
        $this->putJson('/api/profile-user', [
            'email' => $otherUser->email,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        // Allow keeping the same email while updating city & country via PATCH
        $this->patchJson('/api/profile-user', [
            'email' => 'current@example.com',
            'city' => 'الرياض',
            'country' => 'السعودية',
        ])
            ->assertOk()
            ->assertJsonPath('data.email', 'current@example.com')
            ->assertJsonPath('data.city', 'الرياض')
            ->assertJsonPath('data.country', 'السعودية');
    }
}

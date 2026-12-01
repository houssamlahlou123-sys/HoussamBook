<?php

namespace Tests\Feature;

use App\Models\Profile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ProfileImageTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_update_profile_picture(): void
    {
        $profile = Profile::create([
            'name' => 'Test User',
            'email' => 'test-profile-image@example.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this
            ->actingAs($profile)
            ->from('/profile')
            ->put('/profile/image', [
                'picture' => UploadedFile::fake()->image('avatar.jpg'),
            ]);

        $response
            ->assertRedirect('/profile')
            ->assertSessionHas('successModification', 'Profile image updated successfully.');

        $profile->refresh();
        $this->assertNotNull($profile->picture);

        $imagePath = public_path('images/'.$profile->picture);
        $this->assertTrue(File::exists($imagePath));

        File::delete($imagePath);
    }
}

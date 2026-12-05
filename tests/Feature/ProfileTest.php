<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Product;
use App\Models\Section;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_requires_authentication(): void
    {
        $this->get(route('profile.edit'))->assertRedirect(route('login'));
        $this->patch(route('profile.update'))->assertRedirect(route('login'));
    }

    public function test_user_can_update_name_and_email(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('profile.update'), ['name' => 'Ane', 'email' => 'ane@example.com'])
            ->assertRedirect(route('profile.edit'));

        $this->assertSame('ane@example.com', $user->fresh()->email);
    }

    public function test_email_must_be_unique(): void
    {
        $taken = User::factory()->create();

        $this->actingAs(User::factory()->create())
            ->patch(route('profile.update'), ['name' => 'Ane', 'email' => $taken->email])
            ->assertSessionHasErrors('email');
    }

    public function test_password_change_requires_the_current_password(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->put(route('profile.password.update'), [
            'current_password' => 'wrong',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertSessionHasErrorsIn('updatePassword', 'current_password');

        $this->put(route('profile.password.update'), [
            'current_password' => 'password',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('new-password', $user->fresh()->password));
    }

    public function test_deleting_the_account_removes_all_owned_data_and_files(): void
    {
        Storage::fake('public');
        $image = UploadedFile::fake()->create('dish.png', 20, 'image/png')->store('products', 'public');
        $product = Product::factory()->create(['image_path' => $image]);
        $menu = $product->section->menu;
        Section::factory()->for($menu)->has(Product::factory()->count(2))->create();
        Menu::factory()->for($menu->establishment)->has(Section::factory()->count(2))->create();
        $user = $menu->establishment->user;

        $this->actingAs($user)
            ->delete(route('profile.destroy'), ['password' => 'password'])
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertModelMissing($user);
        $this->assertModelMissing($product);
        $this->assertDatabaseCount('products', 0);
        $this->assertDatabaseCount('sections', 0);
        $this->assertDatabaseCount('menus', 0);
        Storage::disk('public')->assertMissing($image);
    }

    public function test_account_deletion_requires_the_password(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->delete(route('profile.destroy'), ['password' => 'wrong'])
            ->assertSessionHasErrorsIn('deleteAccount', 'password');

        $this->assertModelExists($user);
    }
}

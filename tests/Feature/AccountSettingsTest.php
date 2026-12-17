<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\AccountConfirmation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AccountSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_language_is_persisted_and_used_on_other_pages(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->put(route('settings.language'), ['locale' => 'de'])->assertSessionHasErrors('locale');
        $this->put(route('settings.language'), ['locale' => 'el'])->assertRedirect(route('settings.index'));
        $this->assertSame('el', $user->fresh()->locale);
        $this->get(route('games.create'))->assertOk()->assertSee('lang="el"', false)
            ->assertSee(json_decode(file_get_contents(lang_path('el.json')), true)['Organize a game']);
        $this->get(route('chat'))->assertOk()->assertSee('lang="el"', false)
            ->assertSee(json_decode(file_get_contents(lang_path('el.json')), true)['Chat']);
    }

    public function test_settings_updates_the_existing_profile_and_replaces_the_avatar(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('avatars/old.png', 'old avatar');
        $user = User::factory()->create(['avatar' => 'avatars/old.png']);
        $avatar = UploadedFile::fake()->createWithContent('avatar.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+a0AAAAABJRU5ErkJggg==',
        ));

        $this->actingAs($user)->put(route('settings.profile'), [
            'name' => 'Updated profile',
            'city' => 'Athens',
            'latitude' => 37.98,
            'longitude' => 23.73,
            'avatar' => $avatar,
        ])->assertSessionHasNoErrors()->assertRedirect(route('settings.index'));

        $profile = $user->fresh();
        $this->assertSame('Updated profile', $profile->name);
        $this->assertSame('Athens', $profile->location);
        $this->assertSame($user->email, $profile->email);
        Storage::disk('public')->assertExists($profile->avatar);
        Storage::disk('public')->assertMissing('avatars/old.png');
    }

    public function test_email_change_requires_a_password_and_confirmation_from_the_new_address(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'old@example.com']);

        $this->actingAs($user)->get(route('settings.index'))->assertOk()->assertSee('Delete account');
        $this->put(route('profile.update'), ['name' => 'Updated', 'email' => 'bypass@example.com'])
            ->assertSessionHasErrors('email');
        $this->post(route('settings.email.change'), ['email' => 'new@example.com', 'current_password' => 'wrong'])
            ->assertSessionHasErrorsIn('emailChange', ['current_password']);
        $this->post(route('settings.email.change'), ['email' => 'new@example.com', 'current_password' => 'password'])
            ->assertRedirect(route('settings.index'));

        $url = $this->confirmationUrl('new@example.com');
        $this->assertSame('old@example.com', $user->fresh()->email);
        $this->get($url)->assertOk();
        $this->assertSame('old@example.com', $user->fresh()->email);
        $this->post($url)->assertRedirect(route('settings.index'));
        $this->assertSame('new@example.com', $user->fresh()->email);
        $this->post($url)->assertForbidden();
    }

    public function test_password_and_account_deletion_require_credentials_and_explicit_confirmation(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->put(route('settings.password'), [
            'current_password' => 'password',
            'password' => 'new-teamup-pass',
            'password_confirmation' => 'different',
        ])->assertSessionHasErrorsIn('passwordChange', ['password']);
        $this->put(route('settings.password'), [
            'current_password' => 'password',
            'password' => 'new-teamup-pass',
            'password_confirmation' => 'new-teamup-pass',
        ])->assertRedirect(route('settings.index'));

        $this->assertTrue(Hash::check('new-teamup-pass', $user->fresh()->password));
        $this->delete(route('settings.destroy'), ['current_password' => 'password', 'confirmation' => 'DELETE'])
            ->assertSessionHasErrorsIn('deleteAccount', ['current_password']);
        $this->delete(route('settings.destroy'), ['current_password' => 'new-teamup-pass', 'confirmation' => 'cancel'])
            ->assertSessionHasErrorsIn('deleteAccount', ['confirmation']);
        $this->assertDatabaseHas('users', ['id' => $user->id]);
        $this->delete(route('settings.destroy'), ['current_password' => 'new-teamup-pass', 'confirmation' => 'DELETE'])
            ->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_google_linked_accounts_can_set_a_password_using_email_proof(): void
    {
        Notification::fake();
        $user = User::factory()->create(['google_id' => 'google-test']);
        $this->actingAs($user)->post(route('settings.email.proof'))->assertRedirect(route('settings.index'));
        $url = $this->confirmationUrl($user->email);
        $this->post($url)->assertRedirect(route('settings.index'));
        $this->put(route('settings.password'), [
            'password' => 'new-google-password',
            'password_confirmation' => 'new-google-password',
        ])->assertRedirect(route('settings.index'));
        $this->assertTrue(Hash::check('new-google-password', $user->fresh()->password));
    }

    private function confirmationUrl(string $email): string
    {
        $url = '';
        Notification::assertSentOnDemand(AccountConfirmation::class, function ($notification, $channels, $notifiable) use ($email, &$url) {
            if ($notifiable->routeNotificationFor('mail') !== $email) {
                return false;
            }

            $url = $notification->toMail($notifiable)->actionUrl;

            return true;
        });

        return $url;
    }
}

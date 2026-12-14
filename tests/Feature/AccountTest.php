<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_local_reset_mail_contains_a_usable_link(): void
    {
        $user = User::factory()->create();
        $path = storage_path('framework/testing/reset-'.bin2hex(random_bytes(8)).'.log');
        config(['mail.default' => 'log', 'logging.channels.local_mail' => [
            'driver' => 'single', 'path' => $path,
        ]]);
        try {
            $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('status');
            $message = quoted_printable_decode(file_get_contents($path));
            $this->assertSame(1, preg_match('~/reset-password/([a-f0-9]{64})~', $message, $match));
            $this->post('/reset-password', [
                'email' => $user->email,
                'token' => $match[1],
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
            ])->assertRedirect('/login');
        } finally {
            app('log')->channel('local_mail')->getLogger()->close();
            if (is_file($path)) {
                unlink($path);
            }
        }
    }

    public function test_signup_profile_and_password(): void
    {
        $other = User::factory()->create();
        $input = ['name'=>'Learner','email'=>'learner@example.test','password'=>'learning-2026','password_confirmation'=>'learning-2026'];
        $this->get('/register')->assertOk();
        $this->post('/register', $input)->assertRedirect('/');
        $user = User::whereEmail($input['email'])->firstOrFail();
        $this->assertAuthenticatedAs($user);
        $this->get('/')->assertOk()->assertDontSee($other->name);
        $this->get('/profile')->assertOk()->assertSee($user->email);
        $change = ['name'=>'New name','email'=>'updated@example.test'];
        $this->patch('/profile', $change)->assertSessionHasErrors('current_password');
        $this->patch('/profile', $change + ['current_password'=>$input['password']])->assertRedirect('/profile');
        $this->assertSame($change['email'], $user->refresh()->email);
        $this->put('/profile/password', ['current_password'=>$input['password'],'password'=>'replacement2026','password_confirmation'=>'replacement2026'])->assertRedirect('/profile');
        $this->post('/logout');
        $this->post('/register', array_replace($input, ['email'=>$change['email']]))->assertSessionHasErrors('email');
        $this->post('/login',['email'=>$change['email'],'password'=>'replacement2026','remember'=>'1'])->assertRedirect('/');
        $this->assertNotEmpty($user->refresh()->remember_token);
    }

    public function test_reset_is_private_expiring_and_single_use(): void
    {
        Notification::fake();
        $user = User::factory()->create();
        $message = 'If an account matches, a reset link will be sent.';
        foreach (['missing@example.test',$user->email] as $email) {
            $this->post('/forgot-password', compact('email'))->assertSessionHas('status', $message);
        }
        $token = Notification::sent($user, ResetPassword::class)->first()->token;
        $input = ['token'=>$token,'email'=>$user->email,'password'=>'secure-update','password_confirmation'=>'secure-update'];
        $this->get('/reset-password/'.$token)->assertOk();
        $this->post('/reset-password',$input)->assertRedirect('/login');
        $this->assertTrue(Hash::check($input['password'], $user->refresh()->password));
        $this->post('/reset-password',$input)->assertSessionHasErrors('email');
        $input['token'] = \Illuminate\Support\Facades\Password::createToken($user);
        $this->travel(61)->minutes();
        $this->post('/reset-password',$input)->assertSessionHasErrors('email');
    }
}

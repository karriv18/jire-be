<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    public function testCannotLoginWithoutRequiredFields()
    {
        $response = $this->postJson(route('login'));

        
        $response->assertStatus(422); 

        $response->assertInvalid(['password', 'email']);

        $response->assertJsonFragment([
            'status' => false,
            'message' => 'Validation errors',
        ]);
    }

    public function testCanLogin()
    {
        $user = AuthTestHelper::mockUser(); 

        $response = $this->postJson(route('login'), [
            'email' => $user->email, 
            'password' => 'password',
        ]);

        $response->assertStatus(200); 

        $response->assertCookieNotExpired(
            'refresh_token'
        );

        $response->assertJsonStructure([ 
            'status', 
            'message',
            'data' => AuthTestHelper::$loginSuccessBody,
        ]);
        
        $access_token = $response->decodeResponseJson()['data']['access_token'];

        $this->assertTrue(AuthTestHelper::verifyAccessToken($access_token)); 

        AuthTestHelper::clearUser($user);
    }
}

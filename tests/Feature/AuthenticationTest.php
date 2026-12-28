<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\ExpiringAccessToken;
use App\Enums\TokenAbility;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        dump([
            'environment' => app()->environment(),
            'host' => config('database.connections.pgsql.host'),
            'port' => config('database.connections.pgsql.port'),
            'database' => config('database.connections.pgsql.database'),
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_user_can_logout_successfully(): void
    {
        $user = User::factory()->create();

        //
        $accessToken = $user->createToken(
            'access_token',
            [TokenAbility::ACCESS_API->value]
        );

        $refreshToken = $user->createToken(
            'refresh_token',
            [TokenAbility::ISSUE_ACCESS_TOKEN->value]
        );

        $accessTokenId = $accessToken->accessToken->id;
        $refreshTokenId = $refreshToken->accessToken->id;

        $response = $this
            ->withToken($accessToken->plainTextToken)
            ->withCookie('refresh_token', $refreshToken->plainTextToken)
            ->postJson('/api/auth/logout');

        $response
            ->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonPath('message', 'Successfully logged out.');

        $this->assertDatabaseMissing('personal_access_tokens', [
            'id' => $accessTokenId,
        ]);

        $this->assertDatabaseMissing('personal_access_tokens', [
            'id' => $refreshTokenId,
        ]);

        $response->assertCookieExpired('refresh_token');
    }

    public function test_unauthenticated_user_cannot_logout(): void
    {
        $response = $this->postJson('/api/auth/logout');

        $response->assertUnauthorized();
    }

    public function test_logout_does_not_revoke_another_users_refresh_token(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();

        $accessToken = $user->createToken(
            'access_token',
            [TokenAbility::ACCESS_API->value]
        );

        $anotherRefreshToken = $anotherUser->createToken(
            'refresh_token',
            [TokenAbility::ISSUE_ACCESS_TOKEN->value]
        );

        $anotherRefreshTokenId = $anotherRefreshToken->accessToken->id;

        $this
            ->withToken($accessToken->plainTextToken)
            ->withCookie('refresh_token', $anotherRefreshToken->plainTextToken)
            ->postJson('/api/auth/logout')
            ->assertOk();

        // Another user's refresh token must remain untouched
        $this->assertDatabaseHas('personal_access_tokens', [
            'id' => $anotherRefreshTokenId,
        ]);
    }
}

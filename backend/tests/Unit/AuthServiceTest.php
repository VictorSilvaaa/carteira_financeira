<?php

namespace Tests\Unit;

use App\DTOs\LoginDTO;
use App\DTOs\RegisterDTO;
use App\Exceptions\BusinessRuleException;
use App\Models\User;
use App\Models\Wallet;
use App\Repositories\UserRepository;
use App\Repositories\WalletRepository;
use App\Services\AuthService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Mockery;
use Tests\TestCase;

class AuthServiceTest extends TestCase
{
    use RefreshDatabase;

    private function service(): AuthService
    {
        return new AuthService(
            new UserRepository(),
            new WalletRepository()
        );
    }

    public function test_register_creates_user_and_wallet(): void
    {
        $dto = new RegisterDTO('Alice', 'alice@test.com', 'secret');

        $user = $this->service()->register($dto);

        $this->assertDatabaseHas('users', ['id' => $user->id, 'email' => 'alice@test.com']);
        $this->assertDatabaseHas('wallets', ['user_id' => $user->id, 'balance_cents' => 0]);
    }

    public function test_register_throws_when_email_already_exists(): void
    {
        User::factory()->create(['email' => 'alice@test.com']);

        $this->expectException(BusinessRuleException::class);

        $this->service()->register(new RegisterDTO('Alice', 'alice@test.com', 'secret'));
    }

    public function test_login_returns_token_and_user(): void
    {
        $user = User::factory()->create(['email' => 'alice@test.com']);

        $guard = Mockery::mock();
        $factory = Mockery::mock();

        $guard->shouldReceive('attempt')
            ->once()
            ->with(['email' => 'alice@test.com', 'password' => 'secret'])
            ->andReturn('token123');
        $guard->shouldReceive('user')->once()->andReturn($user);
        $guard->shouldReceive('factory')->once()->andReturn($factory);
        $factory->shouldReceive('getTTL')->once()->andReturn(60);

        Auth::shouldReceive('guard')->with('api')->andReturn($guard)->times(3);

        $data = $this->service()->login(new LoginDTO('alice@test.com', 'secret'));

        $this->assertSame('token123', $data['token']);
        $this->assertSame('bearer', $data['token_type']);
        $this->assertSame(3600, $data['expires_in']);
        $this->assertSame($user->id, $data['user']->id);
    }

    public function test_login_with_invalid_credentials_throws_exception(): void
    {
        $guard = Mockery::mock();
        $guard->shouldReceive('attempt')->once()->andReturn(false);

        Auth::shouldReceive('guard')->with('api')->andReturn($guard)->once();

        $this->expectException(BusinessRuleException::class);

        $this->service()->login(new LoginDTO('alice@test.com', 'secret'));
    }

    public function test_me_returns_authenticated_user(): void
    {
        $user = User::factory()->create();
        $guard = Mockery::mock();
        $guard->shouldReceive('user')->once()->andReturn($user);

        Auth::shouldReceive('guard')->with('api')->andReturn($guard)->once();

        $result = $this->service()->me();

        $this->assertSame($user->id, $result->id);
    }

    public function test_logout_calls_guard_logout(): void
    {
        $guard = Mockery::mock();
        $guard->shouldReceive('logout')->once();

        Auth::shouldReceive('guard')->with('api')->andReturn($guard)->once();

        $this->service()->logout();

        $this->assertTrue(true);
    }
}

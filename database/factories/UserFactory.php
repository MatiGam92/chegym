<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Enums\RoleSlug;
use App\Models\Gimnasio;
use App\Models\Role;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'role_id' => Role::where('slug', RoleSlug::Admin->value)->first()?->id,
            'gimnasio_id' => null,
        ]);
    }

    public function recepcionista(Gimnasio $gimnasio): static
    {
        return $this->state(fn () => [
            'role_id' => Role::where('slug', RoleSlug::Recepcionista->value)->first()?->id,
            'gimnasio_id' => $gimnasio->id,
        ]);
    }

    public function cliente(Gimnasio $gimnasio): static
    {
        return $this->state(fn () => [
            'role_id' => Role::where('slug', RoleSlug::Cliente->value)->first()?->id,
            'gimnasio_id' => $gimnasio->id,
        ]);
    }
}

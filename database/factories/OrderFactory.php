public function definition()
{
    return [
        'user_id' => \App\Models\User::inRandomOrder()->first()->id ?? \App\Models\User::factory(),
        'status'  => $this->faker->randomElement(['pending','completed','cancelled']),
        'total'   => $this->faker->randomFloat(2, 100, 1000),
        'created_at' => now(),
        'updated_at' => now(),
    ];
}

<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BlockFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 9999),
            'active' => false,
            'content' => [
                (string) Str::uuid() => [
                    'type' => 'paragraph',
                    'data' => [
                        'content' => '<p>'.fake()->paragraph().'</p>',
                    ],
                ],
            ],
        ];
    }
}

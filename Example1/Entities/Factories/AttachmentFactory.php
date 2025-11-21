<?php

namespace App\Services\Example1\Entities\Factories;

use App\Services\Example1\Entities\Models\Attachment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Attachment>
 */
class AttachmentFactory extends Factory
{
    protected $model = Attachment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $file = storage_path('app/test/test.png');
        return [
            'data' => file_exists($file) ? file_get_contents($file) : '',
        ];
    }


}

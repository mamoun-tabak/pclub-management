<?php

namespace Database\Factories;

use App\Models\Committee;
use Illuminate\Database\Eloquent\Factories\Factory;
use Faker\Factory as FakerFactory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = FakerFactory::create('ar_SA');
        $committee = Committee::first();
        return [
            'name' => $faker->name(),
            'university_id' => '44' . $faker->unique()->numerify('#######'),
            'email' => $faker->unique()->safeEmail(),
            'college' => $faker->randomElement(['هندسة شبكات', 'نظم المعلومات', 'علوم حاسب', 'هندسة', 'طب', 'إدارة أعمال']),
            'level' => $faker->numberBetween(1, 10),
            'phone' => $faker->regexify('05[0-9]{8}'),
            'committee_id' => $committee->id,
            // 'committee_id' => Committee::pluck('id')->random(),
        ];
    }

    public function mamoun()
    {
        return $this->state( function (array $attributes) {
            return [
                'name'=>'مأمون تركي طبق',
                'university_id' => '444206990',
                'email'=>'mamountabak64@gmail.com',
                'college'=>'علوم الحاسب',
                'level'=> 5,
                'phone'=>'+966-56-174-7859',
            ];
        });
    }
}

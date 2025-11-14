<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Faker\Factory as FakerFactory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Committee>
 */
class CommitteeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = FakerFactory::create('ar_SA');
        $committeeNames = [
            'لجنة العلاقات العامة',
            'لجنة القبول والتسجيل',
            'لجنة التدريب',
            'اللجنة الإعلامية',
            'اللجنة التقنية',
            'لجنة التصميم',
            'لجنة البرمجيات',
            'لجنة الاستقبال',
            'لجنة التخطيط',
            'لجنة البحث والتطوير',
            'لجنة الفعاليات',
            'لجنة الشؤون المالية',
            'لجنة التقييم'
        ];
        
        return [
            'name' => $faker->unique()->randomElement($committeeNames),
            'leader' => $faker->name(),
            'deputy' => $faker->name(),
        ];
    }
}

<?php

namespace Database\Seeders;

use App\Services\FreelancerCategoryService;
use Illuminate\Database\Seeder;

class FreelancerCategorySeeder extends Seeder
{
    /**
     * @var FreelancerCategoryService $service
     */
    private FreelancerCategoryService $service;

    /**
     * Constructor
     *
     * @param FreelancerCategoryService $service
     */
    public function __construct(FreelancerCategoryService $service)
    {
        $this->service = $service;
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Electrician', 'icon' => 'freelancer-categories/electrician-icon.png'],
            ['name' => 'Plumber', 'icon' => 'freelancer-categories/plumber-icon.png'],
            ['name' => 'Mason', 'icon' => 'freelancer-categories/mason-icon.png'],
            ['name' => 'Carpenter', 'icon' => 'freelancer-categories/carpenter-icon.png'],
            ['name' => 'Painter', 'icon' => 'freelancer-categories/painter-icon.png'],
            ['name' => 'Welder', 'icon' => 'freelancer-categories/welder-icon.png'],
            ['name' => 'Mechanic', 'icon' => 'freelancer-categories/mechanic-icon.png'],
            ['name' => 'Gardener', 'icon' => 'freelancer-categories/gardener-icon.png'],
            ['name' => 'Cleaner', 'icon' => 'freelancer-categories/cleaner-icon.png'],
            ['name' => 'IT Technician', 'icon' => 'freelancer-categories/it-technician-icon.png'],
        ];

        foreach ($categories as $category) {
            $this->service->updateOrCreate(
                ['name' => $category['name']],
                ['icon' => $category['icon']]
            );
        }
    }
}

<?php
namespace Database\Seeders;

use App\Models\Car;
use App\Models\CarImage;
use App\Models\CarType;
use App\Models\City;
use App\Models\FuelType;
use App\Models\Maker;
use App\Models\Model;
use App\Models\State;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Eloquent\Factories\Sequence;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);


        CarType::factory()
            ->sequence(
                ['name' => 'Sedan'],
                ['name' => 'SUV'],
                ['name' => 'Truck'],
                ['name' => 'Van'],
                ['name' => 'Coupe'],
                ['name' => 'Crossover'],
            )->count(6)
            ->create();

        FuelType::factory()
            ->sequence(
                ['name' => 'Gas'],
                ['name' => 'Diesel'],
                ['name' => 'Electric'],
                ['name' => 'Hybrid'],
            )->count(4)
            ->create();
        $states = [
            'California' => ['Los Angeles', 'San Diego', 'San Jose'],
            'Texas'      => ['Houston', 'Dallas', 'Austin'],
            'Florida'    => ['Miami', 'Orlando', 'Tampa'],
            'New York'   => ['New York City', 'Buffalo', 'Rochester'],
            'Illinois'   => ['Chicago', 'Springfield', 'Naperville'],
            'Arizona'    => ['Phoenix', 'Tucson', 'Mesa'],
            'Nevada'     => ['Las Vegas', 'Reno', 'Henderson'],
            'Ohio'       => ['Columbus', 'Cleveland', 'Cincinnati'],
            'Georgia'    => ['Atlanta', 'Savannah', 'Augusta'],
            'Washington' => ['Seattle', 'Spokane', 'Tacoma'],
        ];

        foreach ($states as $state => $cities) {
            State::factory()
                ->state([
                    'name' => $state,
                ])
                ->has(
                    City::factory()
                        ->sequence(
                            ...array_map(fn($city) => ['name' => $city], $cities)
                        )
                        ->count(count($cities))
                )
                ->create();
        }

// create makers with thier corresponding models
        $makers = [
            'Toyota'    => ['Corolla', 'Camry', 'RAV4'],
            'BMW'       => ['X5', 'X3', '3 Series'],
            'Mercedes'  => ['C-Class', 'E-Class', 'GLA'],
            'Audi'      => ['A4', 'A6', 'Q5'],
            'Ford'      => ['F-150', 'Focus', 'Explorer'],
            'Honda'     => ['Civic', 'Accord', 'CR-V'],
            'Nissan'    => ['Altima', 'Sentra', 'Rogue'],
            'Hyundai'   => ['Elantra', 'Tucson', 'Santa Fe'],
            'Kia'       => ['Sportage', 'Sorento', 'Rio'],
            'Chevrolet' => ['Malibu', 'Impala', 'Tahoe'],
        ];

        foreach ($makers as $maker => $models) {
            Maker::factory()
                ->state(['name' => $maker])
                ->has(
                    Model::factory()
                        ->count(count($models))
                        ->sequence(
                            ...array_map(fn($model) => ['name' => $model], $models)
                        )
                )
                ->create();
        }

        User::factory()->count(5)->create();

        User::factory()->count(2)->has(
            Car::factory()->count(50)
            ->has(
                CarImage::factory()->count(5)->sequence(
                    fn(Sequence $sequence)=> ['postition'=>$sequence->index % 5+1]
                ),'images'
            )->hasFeatures(),'favouredUsers'
        )->create();

    }
}

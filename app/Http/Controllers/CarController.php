<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;
use App\Models\Car;
use App\Models\CarFeatures;
use App\Models\CarType;
use App\Models\City;
use App\Models\FuelType;
use App\Models\Maker;
use App\Models\Model;
use App\Models\State;
use App\Models\User;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        $cars = auth()->user()->cars()
            ->with(['maker', 'model', 'city', 'carType', 'fuelType', 'primaryImage'])
            ->orderByDesc('created_at')
            ->paginate(10);
            
        return view('cars.index', [
            'cars'      => $cars,
            'makers'    => Maker::all(),
            'models'    => Model::all(),
            'states'    => State::all(),
            'cities'    => City::all(),
            'carTypes'  => CarType::all(),
            'fuelTypes' => FuelType::all(),
        ]);
    }

    public function create()
    {
        return view('cars.create', [
            'makers'    => Maker::get(),
            'models'    => Model::get(),
            'carTypes'  => CarType::get(),
            'fuelTypes' => FuelType::get(),
            'states'    => State::get(),
            'cities'    => City::get(),
            'features'  => CarFeatures::get(),
        ]);
    }

    public function store(StoreCarRequest $request)
    {
        $data = $request->validated();
        $data['published_at'] = $request->boolean('published_at') ? now() : null;
        $data['user_id'] = auth()->id();

        $car = Car::create($data);

        $this->saveFeatures($request, $car);
        $this->saveImages($request, $car);

        return redirect()->route('cars.index')->with('success', 'Car created successfully!');
    }

    public function show(Car $car)
    {
        return view('cars.show', ['car' => $car]);
    }

    public function edit(Car $car)
    {
        if ($car->user_id !== auth()->id()) {
            abort(403);
        }

        return view('cars.edit', [
            'car'       => $car,
            'makers'    => Maker::get(),
            'models'    => Model::get(),
            'carTypes'  => CarType::get(),
            'fuelTypes' => FuelType::get(),
            'states'    => State::get(),
            'cities'    => City::get(),
            'features'  => CarFeatures::get(),
        ]);
    }

    public function update(UpdateCarRequest $request, Car $car)
    {
        if ($car->user_id !== auth()->id()) {
            abort(403);
        }

        $data = $request->validated();
        $data['published_at'] = $request->boolean('published_at') ? now() : null;

        $car->update($data);

        $this->saveFeatures($request, $car);
        $this->saveImages($request, $car);

        return redirect()->route('cars.index')->with('success', 'Car updated successfully!');
    }

    public function destroy(Car $car)
    {
        if ($car->user_id !== auth()->id()) {
            abort(403);
        }

        // Delete images from storage
        foreach ($car->images as $image) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($image->image_path);
        }

        $car->delete();

        return redirect()->route('cars.index')->with('success', 'Car deleted successfully!');
    }

    public function search(Request $request)
    {
        $query = Car::query()->whereNotNull('published_at');

        $query->when($request->maker_id, fn($q) => $q->where('maker_id', $request->maker_id));
        $query->when($request->model_id, fn($q) => $q->where('model_id', $request->model_id));
        $query->when($request->city_id, fn($q) => $q->where('city_id', $request->city_id));
        $query->when($request->car_type_id, fn($q) => $q->where('car_type_id', $request->car_type_id));
        $query->when($request->fuel_type_id, fn($q) => $q->where('fuel_type_id', $request->fuel_type_id));
        $query->when($request->year_from, fn($q) => $q->where('year', '>=', $request->year_from));
        $query->when($request->year_to, fn($q) => $q->where('year', '<=', $request->year_to));
        $query->when($request->price_from, fn($q) => $q->where('price', '>=', $request->price_from));
        $query->when($request->price_to, fn($q) => $q->where('price', '<=', $request->price_to));

        $cars = $query->with(['maker', 'model', 'city', 'carType', 'fuelType', 'primaryImage'])->latest()->paginate(8);

        return view('cars.search', [
            'cars'    => $cars,
            'filters' => $request->all(),
        ]);
    }

    public function watchlist()
    {
        $cars = auth()->user()->favouriteCars()
            ->with(['maker', 'model', 'city', 'carType', 'fuelType', 'primaryImage'])
            ->paginate(12);

        return view('cars.watchlist', [
            'cars' => $cars,
        ]);
    }

    public function toggleWatchlist(Car $car)
    {
        $user = auth()->user();
        $isAdded = $user->favouriteCars()->toggle($car->id);

        return response()->json([
            'added' => count($isAdded['attached']) > 0
        ]);
    }

    private function saveFeatures($request, $car): void
    {
        $features = [
            'abs', 'air_conditioning', 'power_windows', 'power_door_locks', 'cruise_control',
            'bluetooth_connectivity', 'remote_start', 'gps_navigation', 'heater_seats',
            'climate_control', 'rear_parking_sensors', 'leather_seats',
        ];

        $data = [];
        foreach ($features as $feature) {
            $data[$feature] = $request->boolean($feature);
        }

        $car->features()->updateOrCreate(['car_id' => $car->id], $data);
    }

    private function saveImages($request, $car): void
    {
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $index => $image) {
                $path = $image->store('cars', 'public');
                $car->images()->create([
                    'image_path' => $path,
                    'postition'  => $car->images()->count() + 1,
                ]);
            }
        }
    }
}


}

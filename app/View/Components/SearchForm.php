<?php

namespace App\View\Components;

use Illuminate\Contracts\View\View;
use Illuminate\View\Component;
use App\Models\Maker;
use App\Models\Model;
use App\Models\State;
use App\Models\City;
use App\Models\CarType;
use App\Models\FuelType;

class SearchForm extends Component
{
    public $makers;
    public $models;
    public $states;
    public $cities;
    public $carTypes;
    public $fuelTypes;

    public function __construct()
    {
        $this->makers = Maker::all();
        $this->models = Model::all();
        $this->states = State::all();
        $this->cities = City::all();
        $this->carTypes = CarType::all();
        $this->fuelTypes = FuelType::all();
    }

    public function render(): View
    {
        return view('components.search-form', [
            'makers' => $this->makers,
            'models' => $this->models,
            'states' => $this->states,
            'cities' => $this->cities,
            'carTypes' => $this->carTypes,
            'fuelTypes' => $this->fuelTypes,
        ]);
    }
}
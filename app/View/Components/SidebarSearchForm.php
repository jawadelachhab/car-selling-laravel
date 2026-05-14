<?php
namespace App\View\Components;

use App\Models\CarType;
use App\Models\City;
use App\Models\FuelType;
use App\Models\Maker;
use App\Models\Model;
use App\Models\State;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class sidebarSearchForm extends Component
{
    public $makers;
    public $models;
    public $states;
    public $cities;
    public $carTypes;
    public $fuelTypes;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {
        $this->makers    = Maker::all();
        $this->models    = Model::all();
        $this->states    = State::all();
        $this->cities    = City::all();
        $this->carTypes  = CarType::all();
        $this->fuelTypes = FuelType::all();
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View | Closure | string
    {
        return view('components.sidebar-search-form', [
            'makers'    => $this->makers,
            'models'    => $this->models,
            'states'    => $this->states,
            'cities'    => $this->cities,
            'carTypes'  => $this->carTypes,
            'fuelTypes' => $this->fuelTypes,
        ]);
    }
}

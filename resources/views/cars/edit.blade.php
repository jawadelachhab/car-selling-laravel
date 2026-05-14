<x-app-layout title="">
    <main>
        <div class="container-small">
            <h1 class="car-details-page-title">Edit Car: {{ $car->maker->name }} {{ $car->model->name }} -
                {{ $car->year }}</h1>
            <form action="{{ route('cars.update', $car->id) }}" method="POST" class="card add-new-car-form">
                @csrf
                @method('PUT') 
                {{-- <div class="form-content">
                    <div class="form-details">
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label>Maker</label>
                                    <select name="maker_id">
                                        <option value="">Maker</option>
                                        @foreach ($makers as $maker)
                                            <option value="{{ $maker->id }}" @selected(old('maker_id', $car->maker_id ?? '') == $maker->id)>
                                                {{ $maker->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <p class="error-message">This field is required</p>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label>Model</label>
                                    <select name="model_id">
                                        <option value="">Model</option>
                                        @foreach ($models as $model)
                                            <option value="{{ $model->id }}" @selected(old('model_id', $car->model_id ?? '') == $model->id)>
                                                {{ $model->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label>Year</label>
                                    <select name="year">
                                        <option value="">Year</option>
                                        @for ($year = now()->year; $year >= 1990; $year--)
                                            <option value="{{ $year }}" @selected(old('year', $car->year ?? '') == $year)>
                                                {{ $year }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Car Type</label>
                            <div class="row">
                                @foreach ($carTypes as $type)
                                    <div class="col">
                                        <label class="inline-radio">
                                            <input type="radio" name="car_type_id" value="{{ $type->id }}"
                                                @checked(old('car_type_id', $car->car_type_id ?? '') == $type->id)>
                                            {{ $type->name }}
                                        </label>
                                    </div>
                                @endforeach




                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label>Price</label>
                                    <input type="number" name="price" value="{{ old('price', $car->price ?? '') }}">
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label>Vin Code</label>
                                    <input type="text" name="vin" value="{{ old('vin', $car->vin ?? '') }}">
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label>Mileage (ml)</label>
                                    <input type="text" name="mileage"
                                        value="{{ old('mileage', $car->mileage ?? '') }}">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Fuel Type</label>
                            <div class="row">
                                @foreach ($fuelTypes as $fuel)
                                    <div class="col">
                                        <label class="inline-radio">
                                            <input type="radio" name="fuel_type_id" value="{{ $fuel->id }}"
                                                @checked(old('fuel_type_id', $car->fuel_type_id ?? '') == $fuel->id)>
                                            {{ $fuel->name }}
                                        </label>
                                    </div>
                                @endforeach

                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label>State/Region</label>
                                    <select name="state_id">
                                        <option value="">State</option>
                                        @foreach ($states as $state)
                                            <option value="{{ $state->id }}" @selected(old('state_id', $car->state_id ?? '') == $state->id)>
                                                {{ $state->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label>City</label>
                                    <select name="city_id">
                                        <option value="">City</option>
                                        @foreach ($cities as $city)
                                            <option value="{{ $city->id }}" @selected(old('city_id', $car->city_id ?? '') == $city->id)>
                                                {{ $city->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col">
                                <div class="form-group">
                                    <label>Address</label>
                                    <input type="text" name="address"
                                        value="{{ old('address', $car->address ?? '') }}" />
                                </div>
                            </div>
                            <div class="col">
                                <div class="form-group">
                                    <label>Phone</label>
                                    <input type="text" name="phone"
                                        value="{{ old('phone', $car->phone ?? '') }}" />
                                </div>
                            </div>
                        </div>
                        @php
                            $features = [
                                'abs',
                                'air_conditioning',
                                'power_windows',
                                'power_door_locks',
                                'cruise_control',
                                'bluetooth_connectivity',
                                'remote_start',
                                'gps_navigation',
                                'heater_seats',
                                'climate_control',
                                'rear_parking_sensors',
                                'leather_seats',
                            ];

                            $chunks = array_chunk($features, ceil(count($features) / 2));
                        @endphp

                        <div class="form-group">
                            <div class="row">
                                @foreach ($chunks as $chunk)
                                    <div class="col">
                                        @foreach ($chunk as $feature)
                                            <label class="checkbox">
                                                <input type="hidden" name="{{ $feature }}" value="0">

                                                <input type="checkbox" name="{{ $feature }}" value="1"
                                                    @checked(old($feature, $car->$feature ?? false))>

                                                {{ ucwords(str_replace('_', ' ', $feature)) }}
                                            </label>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="form-group">
                            <label>Detailed Description</label>
                            <textarea name="description">{{ old('description', $car->description ?? '') }}</textarea>
                        </div>
                        <div class="form-group">
                            <label class="checkbox">
                                <input type="checkbox" name="published_at" value="1" @checked(old('published_at', $car->published_at ?? false))>
                                Published
                            </label>
                        </div>
                    </div>
                    <div class="form-images">
                        <p class="my-large">
                            Manage your images
                            <a href="/car_images.html">From here</a>
                        </p>
                        <div class="car-form-images">
                            <a class="car-form-image-preview">
                                <img src="/img/cars/Lexus-RX200t-2016/1.jpeg" alt="" />
                            </a>
                            <a class="car-form-image-preview">
                                <img src="/img/cars/Lexus-RX200t-2016/2.jpeg" alt="" />
                            </a>
                            <a class="car-form-image-preview">
                                <img src="/img/cars/Lexus-RX200t-2016/3.jpeg" alt="" />
                            </a>
                            <a class="car-form-image-preview">
                                <img src="/img/cars/Lexus-RX200t-2016/4.jpeg" alt="" />
                            </a>
                            <a class="car-form-image-preview">
                                <img src="/img/cars/Lexus-RX200t-2016/5.jpeg" alt="" />
                            </a>
                            <a class="car-form-image-preview">
                                <img src="/img/cars/Lexus-RX200t-2016/6.jpeg" alt="" />
                            </a>
                            <a class="car-form-image-preview">
                                <img src="/img/cars/Lexus-RX200t-2016/7.jpeg" alt="" />
                            </a>
                        </div>
                    </div>
                </div> --}}

                @include('cars._form', ['car' => $car])
                <div class="p-medium" style="width: 100%">
                    <div class="flex justify-end gap-1">
                        <button type="button" class="btn btn-default">Reset</button>
                        <button class="btn btn-primary">Submit</button>
                    </div>
                </div>
            </form>
        </div>
    </main>
</x-app-layout>

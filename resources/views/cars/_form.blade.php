@php
    $car = $car ?? null;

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


<div class="form-content">
    <div class="form-details">
        <div class="row">
            <div class="col">
                {{-- MAKER --}}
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
                    @error('maker_id')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            <div class="col">
                {{-- MODEL --}}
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
                    @error('model_id')
                        <p class="error-message">{{ $message }}</p>
                    @enderror

                </div>
            </div>
            <div class="col">
                {{-- YEAR --}}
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
                    @error('year')
                        <p class="error-message">{{ $message }}</p>
                    @enderror

                </div>
            </div>
        </div>
        {{-- CAR TYPE --}}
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
            @error('car_type_id')
                <p class="error-message">{{ $message }}</p>
            @enderror

        </div>
        <div class="row">
            <div class="col">
                {{-- PRICE --}}
                <div class="form-group">
                    <label>Price</label>
                    <input type="number" name="price" value="{{ old('price', $car->price ?? '') }}">
                    @error('price')
                        <p class="error-message">{{ $message }}</p>
                    @enderror

                </div>
            </div>
            <div class="col">
                {{-- VIN --}}
                <div class="form-group">
                    <label>Vin Code</label>
                    <input type="text" name="vin" value="{{ old('vin', $car->vin ?? '') }}">
                    @error('vin')
                        <p class="error-message">{{ $message }}</p>
                    @enderror

                </div>
            </div>
            <div class="col">
                {{-- MILEAGE --}}
                <div class="form-group">
                    <label>Mileage (ml)</label>
                    <input type="text" name="mileage" value="{{ old('mileage', $car->mileage ?? '') }}">
                    @error('mileage')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
        {{-- FUEL TYPE --}}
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
            @error('fuel_type_id')
                <p class="error-message">{{ $message }}</p>
            @enderror

        </div>
        <div class="row">
            <div class="col">
                {{-- STATE --}}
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
                    @error('state_id')
                        <p class="error-message">{{ $message }}</p>
                    @enderror

                </div>
            </div>
            <div class="col">
                {{-- CITY --}}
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
                    @error('city_id')
                        <p class="error-message">{{ $message }}</p>
                    @enderror

                </div>
            </div>
        </div>
        <div class="row">
            <div class="col">
                {{-- ADDRESS --}}
                <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="address" value="{{ old('address', $car->address ?? '') }}" />
                    @error('address')
                        <p class="error-message">{{ $message }}</p>
                    @enderror

                </div>
            </div>
            <div class="col">
                {{-- PHONE --}}
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $car->phone ?? '') }}" />
                    @error('phone')
                        <p class="error-message">{{ $message }}</p>
                    @enderror

                </div>
            </div>
        </div>

        {{-- FEATURES --}}
        <div class="form-group">
            <div class="row">
                @foreach ($chunks as $chunk)
                    <div class="col">
                        @foreach ($chunk as $feature)
                            <label class="checkbox">
                                <input type="hidden" name="{{ $feature }}" value="0">

                                <input type="checkbox" name="{{ $feature }}" value="1"
                                    @checked(old($feature, $car && $car->features ? $car->features->$feature : false))>

                                {{ ucwords(str_replace('_', ' ', $feature)) }}
                            </label>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>

        {{-- DESCRIPTION --}}
        <div class="form-group">
            <label>Detailed Description</label>
            <textarea name="description">{{ old('description', $car->description ?? '') }}</textarea>
            @error('description')
                <p class="error-message">{{ $message }}</p>
            @enderror

        </div>
        {{-- PUBLISHED --}}
        <div class="form-group">
            <label class="checkbox">
                <input type="checkbox" name="published_at" value="1" @checked(old('published_at', $car?->published_at))>

                Published
            </label>
        </div>
    </div>
    <div class="form-images">
        <div class="form-image-upload">
            <div class="upload-placeholder">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke-width="1.5" stroke="currentColor" style="width: 48px">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v6m3-3H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <input id="carFormImageUpload" type="file" name="images[]" multiple />
        </div>
        <div id="imagePreviews" class="car-form-images">
            @if($car && $car->images)
                @foreach($car->images as $image)
                    <div class="car-form-image-preview">
                        <img src="{{ Storage::url($image->image_path) }}" alt="" />
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</div>

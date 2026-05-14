@props(['isSidebar' => false])

<section class="find-a-car">
    @if (!$isSidebar)
        <div class="container">
    @endif

    <form action="{{ route('cars.search') }}" method="GET" class="find-a-car-form card flex p-medium">

        <div class="find-a-car-inputs">

            {{-- MAKER --}}
            <div class="{{ $isSidebar ? 'form-group' : '' }}">
                @if ($isSidebar)
                    <label class="mb-medium">Maker</label>
                @endif
                <select id="makerSelect" name="maker_id">
                    <option value="">Maker</option>
                    @foreach ($makers as $maker)
                        <option value="{{ $maker->id }}" @selected(request('maker_id') == $maker->id)>
                            {{ $maker->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- MODEL --}}
            <div class="{{ $isSidebar ? 'form-group' : '' }}">
                @if ($isSidebar)
                    <label class="mb-medium">Model</label>
                @endif
                <select id="modelSelect" name="model_id">
                    <option value="">Model</option>
                    @foreach ($models as $model)
                        <option value="{{ $model->id }}" @selected(request('model_id') == $model->id)>
                            {{ $model->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- STATE --}}
            <div class="{{ $isSidebar ? 'form-group' : '' }}">
                @if ($isSidebar)
                    <label class="mb-medium">State</label>
                @endif
                <select id="stateSelect" name="state_id">
                    <option value="">State</option>
                    @foreach ($states as $state)
                        <option value="{{ $state->id }}" @selected(request('state_id') == $state->id)>
                            {{ $state->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- CITY --}}
            <div class="{{ $isSidebar ? 'form-group' : '' }}">
                @if ($isSidebar)
                    <label class="mb-medium">City</label>
                @endif
                <select id="citySelect" name="city_id">
                    <option value="">City</option>
                    @foreach ($cities as $city)
                        <option value="{{ $city->id }}" @selected(request('city_id') == $city->id)>
                            {{ $city->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- TYPE --}}
            <div class="{{ $isSidebar ? 'form-group' : '' }}">
                @if ($isSidebar)
                    <label class="mb-medium">Car Type</label>
                @endif
                <select name="car_type_id">
                    <option value="">Car Type</option>
                    @foreach ($carTypes as $type)
                        <option value="{{ $type->id }}" @selected(request('car_type_id') == $type->id)>
                            {{ $type->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- YEAR --}}
            @if ($isSidebar)
                <div class="{{ $isSidebar ? 'form-group' : '' }}">
                    <label class="mb-medium">Year</label>
                    <div class="flex gap-1">
            @endif

            <div>
                <input type="number" name="year_from" placeholder="Year From" value="{{ request('year_from') }}">
            </div>

            <div>
                <input type="number" name="year_to" placeholder="Year To" value="{{ request('year_to') }}">
            </div>

            @if ($isSidebar)
        </div>
        </div>
        @endif

        {{-- PRICE --}}
        @if ($isSidebar)
            <div class="{{ $isSidebar ? 'form-group' : '' }}">
                <label class="mb-medium">Price</label>
                <div class="flex gap-1">
        @endif

        <div>
            <input type="number" name="price_from" placeholder="Price From" value="{{ request('price_from') }}">
        </div>

        <div>
            <input type="number" name="price_to" placeholder="Price To" value="{{ request('price_to') }}">
        </div>

        @if ($isSidebar)
            </div>
            </div>
        @endif

        {{-- FUEL --}}
        <div class="{{ $isSidebar ? 'form-group' : '' }}">
            @if ($isSidebar)
                <label class="mb-medium">Fuel Type</label>
            @endif
            <div class="flex gap-1">
                <select name="fuel_type_id">
                    <option value="">Fuel Type</option>
                    @foreach ($fuelTypes as $fuel)
                        <option value="{{ $fuel->id }}" @selected(request('fuel_type_id') == $fuel->id)>
                            {{ $fuel->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        </div>

        {{-- ACTIONS --}}
        <div class="{{ $isSidebar ? 'flex' : '' }}">
            @if ($isSidebar)
                <button type="button" onclick="window.location='{{ route('cars.search') }}'"
                    class="btn btn-find-a-car-reset">
                    Reset
                </button>
            @else
                <a href="{{ route('cars.search') }}" class="btn btn-find-a-car-reset">
                    Reset
                </a>
            @endif

            <button class="btn btn-primary btn-find-a-car-submit">
                Search
            </button>
        </div>

    </form>

    @if (!$isSidebar)
        </div>
    @endif
</section>

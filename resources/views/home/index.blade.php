<x-app-layout title="Home Page">
    <!-- Home Slider -->
    <section class="hero-slider">
        <!-- Carousel wrapper -->
        <div class="hero-slides">
            <!-- Item 1 -->
            @foreach ($featuredCars as $car)
                <div class="hero-slide">
                    <div class="container">
                        <div class="slide-content">
                            <h1 class="hero-slider-title">

                                {{ $car->maker->name }} {{ $car->model->name }} - {{ $car->year }} <strong>sell your
                                    car?</strong>
                            </h1>
                            <div class="hero-slider-content">
                                <p>
                                    {!! $car->description !!}
                                </p>

                                <a href="{{ route('cars.show',$car) }}" class="btn btn-hero-slider">Show more</a>
                            </div>
                        </div>
                        <div class="slide-image">
                            <img src="{{ $car->primaryImage ? Storage::url($car->primaryImage->image_path) : '/img/no-image.png' }}" alt="" class="img-responsive" />
                        </div>
                    </div>
                </div>
            @endforeach
           
            <button type="button" class="hero-slide-prev">
                <svg style="width: 18px" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M5 1 1 5l4 4" />
                </svg>
                <span class="sr-only">Previous</span>
            </button>
            <button type="button" class="hero-slide-next">
                <svg style="width: 18px" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 6 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="m1 9 4-4-4-4" />
                </svg>
                <span class="sr-only">Next</span>
            </button>
        </div>
    </section>
    <!--/ Home Slider -->

    <main>
        <!-- Find a car form -->
        <x-search-form />
        <!--/ Find a car form -->

        <!-- New Cars -->
        <section>
            <div class="container">
                <h2>Latest Added Cars</h2>
                <div class="car-items-listing">




                    @foreach ($cars as $car)
                        <x-car-item :$car />
                    @endforeach



                </div>
            </div>
        </section>
        <!--/ New Cars -->
    </main>

    <x-slot:footerLinks>
        <a href="#">Link 3</a>
        <a href="#">Link 4</a>
    </x-slot:footerLinks>

</x-app-layout>

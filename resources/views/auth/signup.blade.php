<x-guest-layout title="Signup" bodyClass="page-signup">


    <h1 class="auth-page-title">Signup</h1>

    <form action="{{ route('register') }}" method="POST">

        @csrf
        {{-- EMAIL --}}

        <div class="form-group">
            <input type="email" name="email" placeholder="Your Email" value="{{ old('email') }}" />
            @error('email')
                <p class="error-message">{{ $message }}</p>
            @enderror

        </div>
        {{-- PASSWORD --}}
        <div class="form-group">
            <input type="password" name="password" placeholder="Your Password" />
            @error('password')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        {{-- CONFIRM PASSWORD --}}
        <div class="form-group">
            <input type="password" name="password_confirmation" placeholder="Repeat Password" />
        </div>
        <hr />
        {{-- NAME (split UI, merged in backend) --}}
        <div class="form-group">
            <input type="text" name="first_name" placeholder="First Name" value="{{ old('first_name') }}" />
        </div>
        <div class="form-group">
            <input type="text" name="last_name" placeholder="Last Name" value="{{ old('last_name') }}" />
            @error('name')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>
        {{-- PHONE --}}
        <div class="form-group">
            <input type="text" name="phone" placeholder="Phone" value="{{ old('phone') }}" />
            @error('phone')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>
        <button class="btn btn-primary btn-login w-full">Register</button>
    </form>


    <x-slot:footerLinks>
        Already have an account? -
        <a href="{{ route('login') }}"> Click here to login </a>

    </x-slot:footerLinks>


    </x-gue-layout>

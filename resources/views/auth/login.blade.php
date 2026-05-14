<x-guest-layout title="Login" bodyClass="page-login">
  <h1 class="auth-page-title">Login</h1>

  <form action="" method="post">
     {{-- EMAIL --}}
        <div class="form-group">
            <input type="email" name="email" placeholder="Your Email" value="{{ old('email') }}" />
            @error('email') <p class="error-message">{{ $message }}</p> @enderror
        </div>

        {{-- PASSWORD --}}
        <div class="form-group">
            <input type="password" name="password" placeholder="Your Password" />
            @error('password') <p class="error-message">{{ $message }}</p> @enderror
        </div>
 
         {{-- RESET LINK --}}
    <div class="text-right mb-medium">
      <a href="/password-reset.html" class="auth-page-password-reset">Reset Password</a>
    </div>

    <button class="btn btn-primary btn-login w-full">Login</button>
  </form>

<x-slot:footerLinks>
                Don't have an account? -
                <a href="{{ route('register') }}"> Click here to create one</a>
  </x-slot:footerLinks>

</x-guest-layout>

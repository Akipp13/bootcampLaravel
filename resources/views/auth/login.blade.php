<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <!-- Centering Container -->
    <div class="vh-100 d-flex align-items-center justify-content-center ">
        <div class="p-4 w-100"
            style=" border-radius: 10px; box-shadow: 0 0 15px rgba(77, 77, 77, 0.5); max-width: 400px;">

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="mb-4 text-center">

                    <h1 class="mb-3 h3 fw-normal">Please sign in</h1>
                </div>

                <div class="mb-3 form-floating">
                    <input type="text" name="username" class="form-control" id="username" placeholder="Username" />
                    <label for="username">Username</label>
                </div>

                <div class="mb-3 form-floating">
                    <input type="password" class="form-control" name="password" id="password" placeholder="Password" />
                    <label for="password">Password</label>
                </div>

                <div class="my-3 form-check text-start">
                    <input class="form-check-input" type="checkbox" id="remember-me" name="remember" />
                    <label class="form-check-label" for="remember-me">
                        Remember me
                    </label>
                </div>

                <button class="py-2 btn bg-light-custom text-primary-custom w-100" type="submit">
                    {{ __('Log in') }}
                </button>

                <p class="mt-5 mb-3 text-center text-light">&copy; 2017–2025</p>
            </form>
        </div>
    </div>
</x-guest-layout>

<x-layouts.app title="Register">
    <div class="mx-auto flex min-h-[60vh] w-full max-w-md items-center">
        <div class="w-full rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <h1 class="mb-6 text-2xl font-bold text-gray-900">Register</h1>

            <form method="POST" action="{{ route('register.submit') }}">
                @csrf
                <x-form-input name="name" label="Name" :value="old('name')" required />
                <x-form-input name="email" label="Email" type="email" :value="old('email')" required />
                <x-form-input name="password" label="Password" type="password" required />
                <x-form-input name="password_confirmation" label="Confirm Password" type="password" required />

                <button type="submit" class="mt-1 w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">Register</button>
            </form>

            <p class="mt-5 text-center text-sm text-gray-600">Already have an account? <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-800">Login</a></p>
        </div>
    </div>
</x-layouts.app>

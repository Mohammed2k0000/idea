<x-layout>

    <x-form title="Register an Account" description="Start Tracking Your Ideas Today">

        <br>
        <x-massages />
        <form action="{{ route('register.store') }}" method="POST" class="space-y-4 mt-10">
            @csrf

            <x-form.field label="Name" name="name" type="text" description="Enter your name" />

            <x-form.field label="Email" name="email" type="email" description="Enter your email" />

            <x-form.field label="Password" name="password" type="password" description="Enter your password" />

            <br>

            <button type="submit" class="btn">Create Account</button>

        </form>

    </x-form>

</x-layout>

<x-layout>
    <x-form title="Login to Your Account" description="Access your ideas and track your progress">
        <form action="" method="POST" class="space-y-4 mt-10">
            @csrf

            <x-form.field label="Email" name="email" type="email" description="Enter your email" />
            <x-form.field label="Password" name="password" type="password" description="Enter your password" />

            <br>

            <button type="submit" class="btn">Login</button>

            </form>
    </x-form>
</x-layout>

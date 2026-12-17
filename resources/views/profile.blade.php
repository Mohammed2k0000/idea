<x-layout>

    <x-form title="Update Profile" description="Update your profile information">

         <br>
         <x-form.message />
         <br>
        <form action="{{ route('profile.update', $user) }}" method="POST" class="space-y-4 mt-10">
            @csrf
            @method('PATCH')

            <x-form.field label="Name" name="name" type="text" description="Enter your name"  value="{{ $user->name }}"/>

            <x-form.field label="Email" name="email" type="email" description="Enter your email"  value="{{ $user->email }}"/>

            <x-form.field label="Password" name="password" type="password" description="Enter your password" />



            <button type="submit" class="btn">Update Account</button>

        </form>

    </x-form>

</x-layout>

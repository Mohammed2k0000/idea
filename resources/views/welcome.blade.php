<x-layout class="py-5">
    @auth
        <p class="text-center text-2xl">Welcome back ,<b>{{ auth()->user()->name }}  </b> !</p>
        <br>
         <a href="{{ route('ideas.index') }}" class="btn btn-primary"> Explore Ideas</a>
    @else
        @if (session('success'))
            <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 3000)" x-show="show" class="alert alert-success text-center">
                {{ session('success') }}
            </div>

        @else
            <div class="text-center">
                <div class="text-6xl mb-4">💡</div>
                <h1 class="text-3xl font-bold mb-4">Welcome to Idea, But we don't know you yet!</h1>
                <p class="text-lg mb-6">Please register to access the full features of our platform.</p>
                <br>
                <a href="{{ route('register') }}" class="btn btn-primary">Register Now</a>
            </div>
        @endif
    @endauth
</x-layout>

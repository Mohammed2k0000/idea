<nav class="border-b border-border px-6">
    <div class="max-w-7xl mx-auto h-16 flex items-center justify-between">

        <div>
            <a href="{{ route('home') }}">
                <img src="/build/logo.png" alt="Idea" width="200">
            </a>
        </div>
        @auth
            <div class="flex gap-4">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-danger">Logout</button>
                </form>
                <a href="{{ route('profile.show') }}" class="btn btn-success">Edit Profile</a
            </div>
        @else
            <div class="flex gap-4">
                <a href="{{ route('login') }}" class="btn btn-success">Sign In</a>
                <a href="{{ route('register') }}" class="btn">Register</a>
            </div>
        @endauth
    </div>
</nav>
<hr class="border-border" />

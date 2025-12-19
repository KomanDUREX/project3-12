<h1>Home page</h1>

<p>Ви залогінені як {{ auth()->user()->email }}</p>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>

<div>
    <h1>User Profile</h1>
    <p>Selamat datang {{ $user->name }}!</p>
    <p>Email: {{ $user->email }}</p>

    <form method="POST" action="{!! url('/login') !!}">
    	@csrf
    		<button style="color:gold; background-color:black">Logout</button>
    </form>
</div>

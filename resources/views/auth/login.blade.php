<div>
    <form method="POST" action="{!! url('login') !!}">
        @csrf
        <h1>Halaman Login</h1>

        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="email" value="{{ old('email') }}" required>
            @error('email')
                <div style="color: red;">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="password" required>
        </div>

        <div>
            <button type="submit">Login</button>
        </div>
    </form>
</div>
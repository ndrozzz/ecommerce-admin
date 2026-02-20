<h2>Ganti Password</h2>

<form method="POST" action="#">
    @csrf

    <label>Password Lama</label><br>
    <input type="password" name="current_password"><br><br>

    <label>Password Baru</label><br>
    <input type="password" name="password"><br><br>

    <label>Konfirmasi Password</label><br>
    <input type="password" name="password_confirmation"><br><br>

    <button>Update Password</button>
</form>

<a href="{{ route('admin.security.index') }}">← Kembali</a>

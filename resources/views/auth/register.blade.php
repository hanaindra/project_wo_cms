@extends('layouts.app')

@section('content')
<div style="background: var(--bg-cream, #faf7f2); min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 3rem 1rem;">
    <div style="background: #ffffff; border: 1px solid var(--border, #eadecc); max-width: 450px; width: 100%; padding: 2.5rem; box-shadow: 0 10px 30px rgba(114, 24, 46, 0.05); border-radius: 4px;">

        <div style="text-align: center; margin-bottom: 2rem;">
            <h2 style="font-family: var(--serif, 'Cormorant Garamond'), serif; font-size: 2.5rem; color: var(--rose-deep, #72182e); font-weight: 500; margin-bottom: 0.5rem;">Registrasi</h2>
            <p style="font-family: var(--sans, 'Jost'), sans-serif; font-size: 0.95rem; color: var(--text-muted, #8a7a6b);">Buat akun untuk memulai perjalanan indah Anda</p>
        </div>

        <form action="{{ route('register.post') }}" method="POST" style="font-family: var(--sans, 'Jost'), sans-serif;">
            @csrf

            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; font-size: 0.9rem; color: var(--rose-deep); margin-bottom: 0.5rem; letter-spacing: 0.5px;">NAMA LENGKAP</label>
                <input type="text" name="name" value="{{ old('name') }}" required style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #eadecc; background: #fff; font-family: inherit; font-size: 0.95rem; outline: none;" placeholder="Nama Anda">
                @error('name')
                <span style="color: #b00020; font-size: 0.85rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; font-size: 0.9rem; color: var(--rose-deep); margin-bottom: 0.5rem; letter-spacing: 0.5px;">EMAIL</label>
                <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #eadecc; background: #fff; font-family: inherit; font-size: 0.95rem; outline: none;" placeholder="nama@email.com">
                @error('email')
                <span style="color: #b00020; font-size: 0.85rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 1.25rem;">
                <label style="display: block; font-size: 0.9rem; color: var(--rose-deep); margin-bottom: 0.5rem; letter-spacing: 0.5px;">PASSWORD</label>
                <input type="password" name="password" required style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #eadecc; background: #fff; font-family: inherit; font-size: 0.95rem; outline: none;" placeholder="Minimal 6 karakter">
                @error('password')
                <span style="color: #b00020; font-size: 0.85rem; margin-top: 0.25rem; display: block;">{{ $message }}</span>
                @enderror
            </div>

            <div style="margin-bottom: 2rem;">
                <label style="display: block; font-size: 0.9rem; color: var(--rose-deep); margin-bottom: 0.5rem; letter-spacing: 0.5px;">KONFIRMASI PASSWORD</label>
                <input type="password" name="password_confirmation" required style="width: 100%; padding: 0.75rem 1rem; border: 1px solid #eadecc; background: #fff; font-family: inherit; font-size: 0.95rem; outline: none;" placeholder="Ulangi password">
            </div>

            <button type="submit" style="width: 100%; background: var(--rose-deep, #72182e); color: #fff; border: 1px solid var(--rose-deep); padding: 0.85rem; font-family: inherit; font-size: 1rem; letter-spacing: 1px; text-transform: uppercase; cursor: pointer; transition: 0.3s; font-weight: 500;">
                Daftar
            </button>
        </form>

        <div style="text-align: center; margin-top: 1.5rem; font-family: var(--sans, 'Jost'), sans-serif; font-size: 0.9rem; color: var(--text-muted);">
            Sudah memiliki akun? <a href="{{ route('login') }}" style="color: var(--gold, #c5a059); text-decoration: none; font-weight: 500;">Login di sini</a>
        </div>
    </div>
</div>
@endsection
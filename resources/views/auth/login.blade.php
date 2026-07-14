@extends('layouts.app')

@section('content')
<div style="min-height: 80vh; display: flex; align-items: center; justify-content: center; padding: 40px 20px; background: #fffcfb;">
    <div style="background: white; border: 1px solid var(--gold); padding: 40px; max-width: 450px; width: 100%; border-radius: 4px; box-shadow: 0 10px 30px rgba(139,92,97,0.05);">

        <div style="text-align: center; margin-bottom: 30px;">
            <h2 style="font-family: var(--serif); font-size: 32px; color: var(--rose-deep); margin-bottom: 8px;">Selamat Datang</h2>
            <p style="font-family: var(--sans); font-size: 14px; color: var(--text-muted);">Silakan masuk untuk mengakses fitur reservasi</p>
        </div>

        @if(session('success'))
        <div style="background: #e6f4ea; color: #1e7e34; padding: 12px; margin-bottom: 20px; font-size: 14px; border-radius: 4px; text-align: center;">
            {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div style="background: #fdf2f2; color: #d32f2f; padding: 12px; margin-bottom: 20px; font-size: 14px; border-radius: 4px;">
            <ul style="margin: 0; padding-left: 20px;">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" style="font-family: var(--sans, 'Jost'), sans-serif;">
            @csrf
            <div style="margin-bottom: 20px;">
                <label style="display: block; font-family: var(--sans); font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--text-main); margin-bottom: 8px;">Alamat Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required style="width: 100%; padding: 12px; border: 1px solid #e2dcd9; font-family: var(--sans); background: #fffcfb; color: var(--text-main); border-radius: 4px;">
            </div>

            <div style="margin-bottom: 25px;">
                <label style="display: block; font-family: var(--sans); font-size: 12px; text-transform: uppercase; letter-spacing: 1px; color: var(--text-main); margin-bottom: 8px;">Kata Sandi</label>
                <input type="password" name="password" required style="width: 100%; padding: 12px; border: 1px solid #e2dcd9; font-family: var(--sans); background: #fffcfb; color: var(--text-main); border-radius: 4px;">
            </div>

            <button type="submit" style="width: 100%; padding: 14px; background: var(--rose-deep); color: white; border: none; font-family: var(--sans); font-weight: 500; text-transform: uppercase; letter-spacing: 1px; cursor: pointer; transition: 0.3s; border-radius: 4px;">
                Masuk
            </button>
        </form>

        <div style="text-align: center; margin-top: 25px; font-family: var(--sans); font-size: 14px; color: var(--text-muted);">
            Belum memiliki akun? <a href="{{ route('register') }}" style="color: var(--rose-deep); text-decoration: none; font-weight: 500;">Daftar Sekarang</a>
        </div>
    </div>
</div>
@endsection
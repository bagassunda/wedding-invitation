@extends('layouts.admin')

@section('title', 'Keamanan Akun & Ganti Password')
@section('page-title', 'Keamanan Akun & Ganti Password')

@section('content')
<div style="max-width: 900px; margin: 0 auto;">
    
    <!-- Top Overview Header Banner -->
    <div style="background: #fff; padding: 1.25rem 1.5rem; border-radius: 12px; border: 1px solid #e2e8f0; margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; box-shadow: 0 2px 4px rgba(0,0,0,0.03);">
        <div style="display: flex; align-items: center; gap: 0.85rem;">
            <div style="width: 44px; height: 44px; border-radius: 10px; background: #eef2ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; font-size: 1.4rem;">
                🔐
            </div>
            <div>
                <strong style="font-size: 1.05rem; color: #1e293b; display: block;">Pengaturan Keamanan &amp; Akun Administrator</strong>
                <small style="color: #64748b;">Perbarui kata sandi dan informasi profil akun Anda secara berkala untuk menjaga keamanan data klien</small>
            </div>
        </div>
        <div>
            <span style="background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; padding: 0.35rem 0.75rem; border-radius: 9999px; font-weight: 600; font-size: 0.775rem; display: inline-flex; align-items: center; gap: 5px;">
                <span style="width: 7px; height: 7px; border-radius: 50%; background: #059669;"></span>
                Akun Terautentikasi
            </span>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(380px, 1fr)); gap: 1.5rem; align-items: start;">
        
        <!-- CARD 1: FORM GANTI PASSWORD -->
        <div class="panel">
            <div class="panel-header" style="border-bottom: 1px solid #f1f5f9;">
                <div>
                    <h3 class="panel-title" style="display: flex; align-items: center; gap: 6px;">
                        <span>🔑</span> Ganti Password
                    </h3>
                    <small style="color: #64748b;">Gunakan kombinasi minimal 8 karakter dengan huruf &amp; angka</small>
                </div>
            </div>
            <div class="panel-body">
                <form action="{{ route('admin.password.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- Password Saat Ini -->
                    <div class="form-group" style="margin-bottom: 1.25rem;">
                        <label class="form-label" style="font-weight: 600;">
                            Password Saat Ini <span style="color: #ef4444;">*</span>
                        </label>
                        <div style="position: relative;">
                            <input 
                                type="password" 
                                name="current_password" 
                                id="inp-current-password" 
                                class="form-control" 
                                placeholder="Masukkan password admin saat ini" 
                                required
                                style="padding-right: 2.5rem;"
                            >
                            <button 
                                type="button" 
                                onclick="togglePasswordVisibility('inp-current-password', this)" 
                                style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #64748b; font-size: 0.9rem;"
                                title="Lihat Password"
                            >
                                👁️
                            </button>
                        </div>
                        @error('current_password')
                            <small style="color: #ef4444; display: block; margin-top: 0.35rem;">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Password Baru -->
                    <div class="form-group" style="margin-bottom: 1.25rem;">
                        <label class="form-label" style="font-weight: 600;">
                            Password Baru <span style="color: #ef4444;">*</span>
                        </label>
                        <div style="position: relative;">
                            <input 
                                type="password" 
                                name="password" 
                                id="inp-new-password" 
                                class="form-control" 
                                placeholder="Minimal 8 karakter" 
                                required
                                style="padding-right: 2.5rem;"
                                oninput="checkPasswordStrength(this.value)"
                            >
                            <button 
                                type="button" 
                                onclick="togglePasswordVisibility('inp-new-password', this)" 
                                style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #64748b; font-size: 0.9rem;"
                                title="Lihat Password"
                            >
                                👁️
                            </button>
                        </div>
                        
                        <!-- Strength Meter Bar -->
                        <div style="margin-top: 0.4rem; display: none;" id="pw-strength-container">
                            <div style="height: 4px; border-radius: 2px; background: #e2e8f0; overflow: hidden; display: flex;">
                                <div id="pw-strength-bar" style="height: 100%; width: 0%; transition: all 0.3s ease;"></div>
                            </div>
                            <small id="pw-strength-text" style="font-size: 0.72rem; color: #64748b; display: block; margin-top: 0.2rem;"></small>
                        </div>

                        @error('password')
                            <small style="color: #ef4444; display: block; margin-top: 0.35rem;">{{ $message }}</small>
                        @enderror
                    </div>

                    <!-- Konfirmasi Password Baru -->
                    <div class="form-group" style="margin-bottom: 1.5rem;">
                        <label class="form-label" style="font-weight: 600;">
                            Ulangi Password Baru <span style="color: #ef4444;">*</span>
                        </label>
                        <div style="position: relative;">
                            <input 
                                type="password" 
                                name="password_confirmation" 
                                id="inp-confirm-password" 
                                class="form-control" 
                                placeholder="Ketik ulang password baru" 
                                required
                                style="padding-right: 2.5rem;"
                            >
                            <button 
                                type="button" 
                                onclick="togglePasswordVisibility('inp-confirm-password', this)" 
                                style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #64748b; font-size: 0.9rem;"
                                title="Lihat Password"
                            >
                                👁️
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center; padding: 0.75rem 1.25rem;">
                        <span>💾</span> Perbarui Password Sekarang
                    </button>
                </form>
            </div>
        </div>

        <!-- CARD 2: PROFIL AKUN & TIPS KEAMANAN -->
        <div style="display: flex; flex-direction: column; gap: 1.5rem;">
            
            <!-- Form Update Profil Nama & Email -->
            <div class="panel">
                <div class="panel-header" style="border-bottom: 1px solid #f1f5f9;">
                    <h3 class="panel-title" style="display: flex; align-items: center; gap: 6px;">
                        <span>👤</span> Informasi Profil Admin
                    </h3>
                </div>
                <div class="panel-body">
                    <form action="{{ route('admin.profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group" style="margin-bottom: 1.25rem;">
                            <label class="form-label" style="font-weight: 600;">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <small style="color: #ef4444; display: block; margin-top: 0.35rem;">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="form-group" style="margin-bottom: 1.5rem;">
                            <label class="form-label" style="font-weight: 600;">Alamat Email Login</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <small style="color: #ef4444; display: block; margin-top: 0.35rem;">{{ $message }}</small>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-secondary" style="width: 100%; justify-content: center; padding: 0.65rem 1.25rem;">
                            <span>💾</span> Simpan Perubahan Profil
                        </button>
                    </form>
                </div>
            </div>

            <!-- Tips Keamanan Akun -->
            <div class="panel" style="background: #f8fafc; border: 1px solid #e2e8f0;">
                <div class="panel-header" style="background: transparent; border-bottom: 1px solid #f1f5f9;">
                    <h4 style="font-size: 0.9rem; color: #1e293b; margin: 0; display: flex; align-items: center; gap: 6px;">
                        <span>🛡️</span> Tips Keamanan Kata Sandi
                    </h4>
                </div>
                <div class="panel-body" style="font-size: 0.825rem; color: #475569; line-height: 1.5;">
                    <ul style="padding-left: 1.25rem; margin: 0; display: flex; flex-direction: column; gap: 0.45rem;">
                        <li>Gunakan kombinasi <strong>huruf besar, huruf kecil, angka, dan simbol</strong>.</li>
                        <li>Hindari menggunakan kata sandi yang mudah ditebak seperti tanggal lahir atau nama umum.</li>
                        <li>Jangan membagikan kata sandi admin kepada pihak yang tidak berwenang.</li>
                        <li>Selalu lakukan <strong>Logout</strong> setelah selesai mengelola acara klien pada perangkat bersama.</li>
                    </ul>
                </div>
            </div>

        </div>

    </div>

</div>

<script>
function togglePasswordVisibility(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = '🙈';
    } else {
        input.type = 'password';
        btn.textContent = '👁️';
    }
}

function checkPasswordStrength(pw) {
    const container = document.getElementById('pw-strength-container');
    const bar = document.getElementById('pw-strength-bar');
    const text = document.getElementById('pw-strength-text');
    if (!container || !bar || !text) return;

    if (!pw || pw.length === 0) {
        container.style.display = 'none';
        return;
    }

    container.style.display = 'block';
    let score = 0;

    if (pw.length >= 8) score += 25;
    if (pw.length >= 12) score += 15;
    if (/[A-Z]/.test(pw)) score += 20;
    if (/[0-9]/.test(pw)) score += 20;
    if (/[^A-Za-z0-9]/.test(pw)) score += 20;

    bar.style.width = score + '%';

    if (score < 40) {
        bar.style.background = '#ef4444';
        text.style.color = '#ef4444';
        text.textContent = 'Kekuatan: Lemah (tambahkan variasi huruf besar, angka, dan simbol)';
    } else if (score < 75) {
        bar.style.background = '#f59e0b';
        text.style.color = '#d97706';
        text.textContent = 'Kekuatan: Sedang (cukup aman)';
    } else {
        bar.style.background = '#10b981';
        text.style.color = '#059669';
        text.textContent = 'Kekuatan: Sangat Kuat 👍';
    }
}
</script>
@endsection

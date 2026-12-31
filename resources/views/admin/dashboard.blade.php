@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Ringkasan')

@section('content')
<!-- Filter & Switcher Bar -->
<div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1.5rem; background: #fff; padding: 1.1rem 1.35rem; border-radius: 12px; border: 1px solid #e2e8f0; box-shadow: 0 2px 4px rgba(0,0,0,0.03);">
    <div style="display: flex; align-items: center; gap: 0.85rem;">
        <span style="font-size: 1.35rem; background: #eef2ff; padding: 0.4rem 0.6rem; border-radius: 8px;">🎯</span>
        <div>
            <strong style="font-size: 1rem; color: #1e293b; display: block;">Cari & Pilih Klien Pernikahan:</strong>
            <small style="color: #64748b;">Ketik nama klien, kode, atau mempelai untuk memfilter data dashboard secara instan</small>
        </div>
    </div>

    <!-- Searchable Combobox on Dashboard -->
    <div style="display: flex; align-items: center; gap: 0.75rem; flex-wrap: wrap;">
        <div class="dash-combobox-wrapper" style="position: relative; width: 340px; max-width: 100%;">
            <div style="position: relative; display: flex; align-items: center;">
                <input 
                    type="text" 
                    id="dashComboboxInput" 
                    class="form-control" 
                    style="padding-right: 2.25rem; font-weight: 600; border-color: #4f46e5; background: #f8fafc; font-size: 0.875rem;"
                    placeholder="🔍 Ketik nama / kode / mempelai..."
                    value="{{ $selectedEvent ? '[' . ($selectedEvent->client_code ?? ('CL-' . $selectedEvent->id)) . '] ' . $selectedEvent->client_name : '🌐 Semua Klien (Ringkasan Global)' }}"
                    autocomplete="off"
                    onfocus="openDashCombobox()"
                    oninput="filterDashCombobox(this.value)"
                    onkeydown="handleDashComboboxKeydown(event)"
                >
                <button type="button" onclick="toggleDashCombobox()" style="position: absolute; right: 8px; background: none; border: none; cursor: pointer; color: #64748b; font-size: 0.75rem; padding: 4px;" title="Buka Daftar">
                    ▼
                </button>
            </div>

            <!-- Dropdown Results Panel -->
            <div id="dashComboboxDropdown" style="display: none; position: absolute; top: calc(100% + 4px); left: 0; right: 0; background: #fff; border: 1px solid #cbd5e1; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.15); max-height: 280px; overflow-y: auto; z-index: 1000;">
                <div id="dashComboboxList">
                    <!-- Global Option -->
                    <div 
                        class="dash-combobox-item" 
                        data-search="semua all global ringkasan seluruh"
                        data-url="{{ route('admin.dashboard', ['event_id' => 'all']) }}"
                        onclick="selectDashComboboxItem('{{ route('admin.dashboard', ['event_id' => 'all']) }}')"
                        style="padding: 0.65rem 0.85rem; border-bottom: 1px solid #f1f5f9; cursor: pointer; {{ !$selectedEvent ? 'background: #eef2ff;' : '' }}"
                    >
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <strong style="font-size: 0.875rem; color: #1e293b;">🌐 Semua Klien (Ringkasan Global)</strong>
                            @if(!$selectedEvent)
                                <span style="color: #4f46e5; font-size: 0.75rem; font-weight: 700;">✓ Aktif</span>
                            @endif
                        </div>
                        <small style="color: #64748b; font-size: 0.75rem;">Tampilkan total akumulasi statistik</small>
                    </div>

                    @foreach($events as $ev)
                        <div 
                            class="dash-combobox-item" 
                            data-search="{{ strtolower($ev->client_code . ' ' . $ev->client_name . ' ' . $ev->groom_nickname . ' ' . $ev->bride_nickname . ' ' . $ev->slug . ' ' . $ev->theme_label) }}"
                            data-url="{{ route('admin.dashboard', ['event_id' => $ev->id]) }}"
                            onclick="selectDashComboboxItem('{{ route('admin.dashboard', ['event_id' => $ev->id]) }}')"
                            style="padding: 0.65rem 0.85rem; border-bottom: 1px solid #f1f5f9; cursor: pointer; {{ $selectedEvent && $selectedEvent->id === $ev->id ? 'background: #eef2ff;' : '' }}"
                        >
                            <div style="display: flex; justify-content: space-between; align-items: center;">
                                <span style="font-family: monospace; font-size: 0.75rem; font-weight: 700; background: #e0e7ff; color: #4f46e5; padding: 0.15rem 0.4rem; border-radius: 4px;">
                                    {{ $ev->client_code ?? ('CL-' . $ev->id) }}
                                </span>
                                @if($selectedEvent && $selectedEvent->id === $ev->id)
                                    <span style="color: #4f46e5; font-size: 0.75rem; font-weight: 700;">✓ Aktif</span>
                                @endif
                            </div>
                            <div style="font-weight: 600; color: #1e293b; font-size: 0.875rem; margin-top: 0.2rem;">
                                {{ $ev->client_name }}
                            </div>
                            <div style="font-size: 0.75rem; color: #64748b; display: flex; justify-content: space-between; margin-top: 0.1rem;">
                                <span>{{ $ev->groom_nickname }} &amp; {{ $ev->bride_nickname }} &bull; {{ $ev->theme_label }}</span>
                                <span style="color: #c59b4e;">/{{ $ev->slug }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div id="dashComboboxEmpty" style="display: none; padding: 1.25rem; text-align: center; color: #94a3b8; font-size: 0.85rem;">
                    <p style="margin: 0 0 0.5rem 0;">Tidak ditemukan klien yang cocok.</p>
                    <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm" style="font-size: 0.75rem;">
                        ➕ Buat Klien Baru
                    </a>
                </div>
            </div>
        </div>

        @if($selectedEvent)
            <a href="{{ route('admin.dashboard', ['event_id' => 'all']) }}" class="btn btn-secondary btn-sm" title="Kembali ke Ringkasan Global">
                🌐 Lihat Semua Klien
            </a>
        @endif
    </div>
</div>

@if($selectedEvent)
    <!-- Info Banner for Selected Client -->
    <div class="panel" style="background: linear-gradient(135deg, #4f46e5, #7c3aed); color: #fff; border: none; margin-bottom: 1.75rem; box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.3);">
        <div class="panel-body" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem; padding: 1.5rem 1.75rem;">
            <div>
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.35rem;">
                    <span style="background: rgba(255,255,255,0.2); padding: 0.2rem 0.6rem; border-radius: 6px; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.5px; font-family: monospace;">
                        {{ $selectedEvent->client_code ?? ('CL-' . $selectedEvent->id) }}
                    </span>
                    <span style="color: #c7d2fe; font-size: 0.85rem; font-weight: 500;">
                        Klien: <strong>{{ $selectedEvent->client_name }}</strong>
                    </span>
                </div>
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 0.35rem; color: #fff;">
                    {{ $selectedEvent->groom_nickname }} & {{ $selectedEvent->bride_nickname }}'s Wedding
                </h2>
                <p style="color: #e0e7ff; font-size: 0.925rem; margin: 0;">
                    🗓️ Tanggal: <strong>{{ \Carbon\Carbon::parse($selectedEvent->wedding_date)->translatedFormat('l, d F Y') }}</strong> &bull; 🎨 Tema: <strong>{{ $selectedEvent->theme_label }}</strong> &bull; 📍 Lokasi: {{ $selectedEvent->akad_location }}
                </p>
            </div>
            <div style="display: flex; gap: 0.6rem; flex-wrap: wrap;">
                <a href="{{ route('admin.guests.create', ['event_id' => $selectedEvent->id]) }}" class="btn" style="background: #fff; color: #4f46e5; font-weight: 600; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                    ➕ Tambah Tamu
                </a>
                <a href="{{ route('admin.generator.index', $selectedEvent->slug) }}" target="_blank" class="btn" style="background: rgba(255,255,255,0.2); color: #fff; font-weight: 600; border: 1px solid rgba(255,255,255,0.4);">
                    ✨ Studio Generator
                </a>
                <a href="{{ url('/' . $selectedEvent->slug) }}" target="_blank" class="btn" style="background: rgba(255,255,255,0.2); color: #fff; font-weight: 600; border: 1px solid rgba(255,255,255,0.4);">
                    🌐 Undangan Tamu
                </a>
                <a href="{{ route('admin.settings.index', ['event_id' => $selectedEvent->id]) }}" class="btn" style="background: rgba(255,255,255,0.2); color: #fff; font-weight: 600; border: 1px solid rgba(255,255,255,0.4);">
                    ⚙️ Desain
                </a>
            </div>
        </div>
    </div>
@else
    <!-- Info Banner for Global Overview -->
    <div class="panel" style="background: linear-gradient(135deg, #1e293b, #334155); color: #fff; border: none; margin-bottom: 1.75rem; box-shadow: 0 10px 25px -5px rgba(30, 41, 59, 0.3);">
        <div class="panel-body" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem; padding: 1.5rem 1.75rem;">
            <div>
                <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.35rem;">
                    <span style="background: #4f46e5; padding: 0.2rem 0.6rem; border-radius: 6px; font-size: 0.75rem; font-weight: 700;">
                        RINGKASAN GLOBAL
                    </span>
                    <span style="color: #cbd5e1; font-size: 0.85rem;">
                        Total: <strong>{{ $events->count() }} Klien Pernikahan Aktif</strong>
                    </span>
                </div>
                <h2 style="font-size: 1.5rem; font-weight: 700; margin-bottom: 0.35rem; color: #fff;">
                    Pusat Kendali Undangan Seluruh Klien
                </h2>
                <p style="color: #94a3b8; font-size: 0.925rem; margin: 0;">
                    Menampilkan akumulasi data tamu, konfirmasi kehadiran, dan doa restu lintas seluruh klien pernikahan.
                </p>
            </div>
            <div style="display: flex; gap: 0.6rem; flex-wrap: wrap;">
                <a href="{{ route('admin.events.create') }}" class="btn" style="background: #4f46e5; color: #fff; font-weight: 600;">
                    ➕ Tambah Klien Baru
                </a>
                <a href="{{ route('admin.events.index') }}" class="btn" style="background: rgba(255,255,255,0.15); color: #fff; font-weight: 600; border: 1px solid rgba(255,255,255,0.25);">
                    💍 Kelola Semua Acara
                </a>
            </div>
        </div>
    </div>
@endif

<!-- Metric Cards -->
<div class="grid-stats">
    <div class="stat-card">
        <div class="stat-info">
            <p>{{ $selectedEvent ? 'Total Tamu Klien Ini' : 'Total Seluruh Tamu' }}</p>
            <h3>{{ $totalGuests }}</h3>
        </div>
        <div class="stat-icon icon-blue">👥</div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <p>Konfirmasi Hadir</p>
            <h3 style="color: #10b981;">{{ $attendingGuests }} <span style="font-size: 0.9rem; font-weight: normal; color: #64748b;">({{ $totalPaxAttending }} pax)</span></h3>
        </div>
        <div class="stat-icon icon-green">✅</div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <p>Tidak Bisa Hadir</p>
            <h3 style="color: #ef4444;">{{ $declinedGuests }}</h3>
        </div>
        <div class="stat-icon icon-red">❌</div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <p>Belum Konfirmasi</p>
            <h3 style="color: #f59e0b;">{{ $pendingGuests }}</h3>
        </div>
        <div class="stat-icon icon-yellow">⏳</div>
    </div>

    <div class="stat-card">
        <div class="stat-info">
            <p>Total Ucapan & Doa</p>
            <h3>{{ $totalWishes }}</h3>
        </div>
        <div class="stat-icon icon-purple">💌</div>
    </div>
</div>

@if(!$selectedEvent)
    <!-- All Clients Overview Table (Shown when Global View is active) -->
    <div class="panel" style="margin-bottom: 2rem;">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">💍 Daftar Acara & Klien Pernikahan</h3>
                <small style="color: #64748b;">Ringkasan tamu dan akses cepat ke masing-masing studio generator & undangan</small>
            </div>
            <a href="{{ route('admin.events.create') }}" class="btn btn-primary btn-sm">
                <span>➕</span> Tambah Acara Baru
            </a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th class="sortable">Kode</th>
                        <th class="sortable">Nama Klien / Pasangan</th>
                        <th class="sortable">Tanggal Acara</th>
                        <th class="sortable">Jumlah Tamu</th>
                        <th class="sortable">Ucapan</th>
                        <th>Link Generator Klien</th>
                        <th>Halaman Undangan</th>
                        <th style="text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($allEventsSummary as $eventItem)
                        <tr>
                            <td>
                                <span style="font-family: monospace; font-weight: 700; color: #4f46e5; background: #eef2ff; padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">
                                    {{ $eventItem->client_code ?? ('CL-' . $eventItem->id) }}
                                </span>
                            </td>
                            <td>
                                <strong>{{ $eventItem->client_name }}</strong>
                                <br><small style="color: #64748b;">{{ $eventItem->groom_nickname }} & {{ $eventItem->bride_nickname }} &bull; 🎨 {{ $eventItem->theme_label }}</small>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($eventItem->wedding_date)->format('d M Y') }}</td>
                            <td>
                                <span class="badge badge-group">{{ $eventItem->guests_count }} Tamu</span>
                            </td>
                            <td>
                                <span class="badge badge-vip">{{ $eventItem->wishes_count }} Doa</span>
                            </td>
                            <td>
                                <a href="{{ url('/generator/' . $eventItem->slug) }}" target="_blank" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 4px;">
                                    <span>✨</span> Generator Tamu
                                </a>
                            </td>
                            <td>
                                <a href="{{ url('/' . $eventItem->slug) }}" target="_blank" style="color: #c59b4e; font-weight: 600; text-decoration: underline; font-size: 0.85rem;">
                                    /{{ $eventItem->slug }}
                                </a>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: flex; gap: 0.4rem; justify-content: flex-end;">
                                    <a href="{{ route('admin.dashboard', ['event_id' => $eventItem->id]) }}" class="btn btn-primary btn-sm" title="Buka Dashboard Khusus Klien Ini">
                                        📊 Filter Klien
                                    </a>
                                    <a href="{{ route('admin.events.edit', $eventItem) }}" class="btn btn-secondary btn-sm" title="Edit Data Acara">
                                        ✏️
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; color: #94a3b8; padding: 2rem;">Belum ada acara klien terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endif

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 1.5rem;">
    <!-- Latest RSVPs -->
    <div class="panel">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">Tamu Terbaru {{ $selectedEvent ? "({$selectedEvent->client_name})" : '' }}</h3>
                <small style="color: #64748b;">Konfirmasi kehadiran tamu</small>
            </div>
            <a href="{{ route('admin.guests.index', $selectedEvent ? ['event_id' => $selectedEvent->id] : []) }}" style="font-size: 0.85rem; color: #4f46e5; text-decoration: none; font-weight: 600;">Lihat Semua &rarr;</a>
        </div>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th class="sortable">Nama Tamu</th>
                        @if(!$selectedEvent) <th class="sortable">Klien</th> @endif
                        <th class="sortable">Kategori</th>
                        <th class="sortable">Status</th>
                        <th>Link</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($latestGuests as $guest)
                        <tr>
                            <td>
                                <strong>{{ $guest->name }}</strong>
                                @if($guest->phone)
                                    <br><small style="color: #64748b;">{{ $guest->phone }}</small>
                                @endif
                            </td>
                            @if(!$selectedEvent)
                                <td>
                                    <span style="font-size: 0.75rem; color: #4f46e5; font-weight: 600;">
                                        {{ $guest->event->client_name ?? '-' }}
                                    </span>
                                </td>
                            @endif
                            <td><span class="badge badge-group">{{ $guest->group }}</span></td>
                            <td>
                                @if($guest->status === 'attending')
                                    <span class="badge badge-attending">Hadir ({{ $guest->pax }} pax)</span>
                                @elseif($guest->status === 'declined')
                                    <span class="badge badge-declined">Tidak Hadir</span>
                                @else
                                    <span class="badge badge-pending">Menunggu</span>
                                @endif
                            </td>
                            <td>
                                <button type="button" onclick="copyToClipboard('{{ $guest->invitation_url }}')" class="btn btn-secondary btn-sm" title="Salin Link">
                                    📋 Salin
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $selectedEvent ? 4 : 5 }}" style="text-align: center; color: #94a3b8; padding: 2rem;">Belum ada tamu undangan terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Latest Wishes -->
    <div class="panel">
        <div class="panel-header">
            <div>
                <h3 class="panel-title">Ucapan Terbaru {{ $selectedEvent ? "({$selectedEvent->client_name})" : '' }}</h3>
                <small style="color: #64748b;">Pesan doa & restu</small>
            </div>
            <a href="{{ route('admin.wishes.index', $selectedEvent ? ['event_id' => $selectedEvent->id] : []) }}" style="font-size: 0.85rem; color: #4f46e5; text-decoration: none; font-weight: 600;">Lihat Semua &rarr;</a>
        </div>
        <div class="panel-body" style="padding: 1rem 1.5rem;">
            @forelse($latestWishes as $wish)
                <div style="padding: 0.875rem 0; border-bottom: 1px solid #f1f5f9;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.35rem;">
                        <div>
                            <strong>{{ $wish->guest_name }}</strong>
                            @if(!$selectedEvent && $wish->event)
                                <span style="font-size: 0.75rem; background: #eef2ff; color: #4f46e5; padding: 0.15rem 0.4rem; border-radius: 4px; margin-left: 0.4rem;">
                                    {{ $wish->event->client_name }}
                                </span>
                            @endif
                        </div>
                        <small style="color: #94a3b8;">{{ $wish->created_at->diffForHumans() }}</small>
                    </div>
                    <p style="font-size: 0.875rem; color: #475569; margin: 0;">"{{ $wish->message }}"</p>
                </div>
            @empty
                <p style="text-align: center; color: #94a3b8; padding: 2rem 0; margin: 0;">Belum ada ucapan & doa restu.</p>
            @endforelse
        </div>
    </div>
</div>

<script>
const currentDashLabel = @json($selectedEvent ? '[' . ($selectedEvent->client_code ?? ('CL-' . $selectedEvent->id)) . '] ' . $selectedEvent->client_name : '🌐 Semua Klien (Ringkasan Global)');

function openDashCombobox() {
    const dropdown = document.getElementById('dashComboboxDropdown');
    const input = document.getElementById('dashComboboxInput');
    dropdown.style.display = 'block';
    filterDashCombobox(input.value === currentDashLabel ? '' : input.value);
}

function toggleDashCombobox() {
    const dropdown = document.getElementById('dashComboboxDropdown');
    if (dropdown.style.display === 'none' || dropdown.style.display === '') {
        openDashCombobox();
        document.getElementById('dashComboboxInput').focus();
    } else {
        dropdown.style.display = 'none';
    }
}

function filterDashCombobox(query) {
    const q = query.trim().toLowerCase();
    const items = document.querySelectorAll('.dash-combobox-item');
    const emptyNotice = document.getElementById('dashComboboxEmpty');
    let visibleCount = 0;

    items.forEach(item => {
        const searchData = item.getAttribute('data-search') || '';
        if (q === '' || searchData.includes(q)) {
            item.style.display = 'block';
            visibleCount++;
        } else {
            item.style.display = 'none';
        }
    });

    emptyNotice.style.display = (visibleCount === 0) ? 'block' : 'none';
}

function selectDashComboboxItem(url) {
    window.location.href = url;
}

function handleDashComboboxKeydown(event) {
    const dropdown = document.getElementById('dashComboboxDropdown');
    if (event.key === 'Enter') {
        event.preventDefault();
        const visibleItem = document.querySelector('.dash-combobox-item:not([style*="display: none"])');
        if (visibleItem) {
            const url = visibleItem.getAttribute('data-url');
            if (url) window.location.href = url;
        }
    } else if (event.key === 'Escape') {
        dropdown.style.display = 'none';
        document.getElementById('dashComboboxInput').value = currentDashLabel;
    }
}

document.addEventListener('click', function(e) {
    const wrapper = document.querySelector('.dash-combobox-wrapper');
    const dropdown = document.getElementById('dashComboboxDropdown');
    if (wrapper && dropdown && !wrapper.contains(e.target)) {
        dropdown.style.display = 'none';
        const input = document.getElementById('dashComboboxInput');
        if (input && input.value.trim() === '') {
            input.value = currentDashLabel;
        }
    }
});
</script>
@endsection


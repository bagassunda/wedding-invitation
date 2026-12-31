@extends('layouts.admin')

@section('title', 'Manajemen Acara & Klien')
@section('page-title', 'Daftar Acara / Klien Pengantin')

@section('content')
<!-- Metric Summary Cards -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
    <div class="panel" style="padding: 1.25rem; display: flex; align-items: center; gap: 1rem; margin-bottom: 0;">
        <div style="width: 44px; height: 44px; border-radius: 12px; background: #eef2ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
            💍
        </div>
        <div>
            <span style="font-size: 0.75rem; color: #64748b; font-weight: 600; text-transform: uppercase;">Total Acara Klien</span>
            <div style="font-size: 1.5rem; font-weight: 700; color: #1e293b; line-height: 1.2;">{{ $totalClientsCount }}</div>
        </div>
    </div>

    <div class="panel" style="padding: 1.25rem; display: flex; align-items: center; gap: 1rem; margin-bottom: 0;">
        <div style="width: 44px; height: 44px; border-radius: 12px; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
            ✅
        </div>
        <div>
            <span style="font-size: 0.75rem; color: #64748b; font-weight: 600; text-transform: uppercase;">Klien Aktif</span>
            <div style="font-size: 1.5rem; font-weight: 700; color: #059669; line-height: 1.2;">{{ $activeClientsCount }}</div>
        </div>
    </div>

    <div class="panel" style="padding: 1.25rem; display: flex; align-items: center; gap: 1rem; margin-bottom: 0;">
        <div style="width: 44px; height: 44px; border-radius: 12px; background: #fef2f2; color: #dc2626; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
            ⏳
        </div>
        <div>
            <span style="font-size: 0.75rem; color: #64748b; font-weight: 600; text-transform: uppercase;">Kedaluwarsa / Nonaktif</span>
            <div style="font-size: 1.5rem; font-weight: 700; color: #dc2626; line-height: 1.2;">{{ $inactiveClientsCount }}</div>
        </div>
    </div>
</div>

<!-- Filter Toolbar Card -->
<div class="panel" style="margin-bottom: 1.5rem;">
    <div class="panel-body" style="padding: 1.25rem;">
        <form method="GET" action="{{ route('admin.events.index') }}" style="display: flex; flex-direction: column; gap: 1rem;">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; align-items: flex-end;">
                <!-- Search Keyword -->
                <div style="grid-column: span 2;">
                    <label class="form-label" style="font-size: 0.8rem;">🔍 Cari Klien / Mempelai / Slug / Kode</label>
                    <input 
                        type="text" 
                        name="search" 
                        data-table-search="#eventsTable"
                        value="{{ request('search') }}" 
                        placeholder="Contoh: Rizky, Dinda, rizky-dinda, CL-001..." 
                        class="form-control"
                    >
                </div>

                <!-- Status Filter -->
                <div>
                    <label class="form-label" style="font-size: 0.8rem;">Status Undangan</label>
                    <select name="status" class="form-control">
                        <option value="all" {{ request('status') === 'all' || !request('status') ? 'selected' : '' }}>Semua Status</option>
                        <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>🟢 Aktif</option>
                        <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>🔴 Nonaktif / Kedaluwarsa</option>
                    </select>
                </div>

                <!-- Theme Filter -->
                <div>
                    <label class="form-label" style="font-size: 0.8rem;">Tema Visual</label>
                    <select name="theme" class="form-control">
                        <option value="all" {{ request('theme') === 'all' || !request('theme') ? 'selected' : '' }}>Semua Tema</option>
                        @php($collectionPrices = \App\Models\PricingPackage::collectionPrices())
                @foreach($themeOptions as $groupName => $groupThemes)
                            <optgroup label="{{ $groupName }}">
                                @foreach($groupThemes as $themeMeta)
                                    <option value="{{ $themeMeta['key'] }}" {{ request('theme') === $themeMeta['key'] ? 'selected' : '' }}>
                                        {{ $themeMeta['name'] }} — {{ ucfirst($themeMeta['tier']) }} · {{ $collectionPrices->get($themeMeta['tier'])?->formatted_promo_price ?? 'Belum dijual' }}
                                    </option>
                                @endforeach
                            </optgroup>
                        @endforeach
                    </select>
                </div>

                <!-- Sort Order -->
                <div>
                    <label class="form-label" style="font-size: 0.8rem;">Urutkan</label>
                    <select name="sort" class="form-control">
                        <option value="latest" {{ request('sort') === 'latest' || !request('sort') ? 'selected' : '' }}>Terbaru Dibuat</option>
                        <option value="oldest" {{ request('sort') === 'oldest' ? 'selected' : '' }}>Terlama Dibuat</option>
                        <option value="wedding_asc" {{ request('sort') === 'wedding_asc' ? 'selected' : '' }}>Tanggal Acara Terdekat</option>
                        <option value="wedding_desc" {{ request('sort') === 'wedding_desc' ? 'selected' : '' }}>Tanggal Acara Terjauh</option>
                        <option value="name_asc" {{ request('sort') === 'name_asc' ? 'selected' : '' }}>Nama Klien (A-Z)</option>
                    </select>
                </div>
            </div>

            <!-- Action Buttons -->
            <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #f1f5f9; padding-top: 0.75rem; flex-wrap: wrap; gap: 0.5rem;">
                <div style="font-size: 0.8rem; color: #64748b;">
                    Menampilkan <strong>{{ $events->total() }}</strong> acara klien
                    @if(request()->hasAny(['search', 'status', 'theme', 'sort']) && (request('search') || request('status') !== 'all' || request('theme') !== 'all'))
                        <span class="badge badge-group" style="margin-left: 0.5rem; background: #e0e7ff; color: #4338ca;">Filter Aktif</span>
                    @endif
                </div>

                <div style="display: flex; gap: 0.5rem;">
                    @if(request()->hasAny(['search', 'status', 'theme', 'sort']))
                        <a href="{{ route('admin.events.index') }}" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 0.35rem;">
                            <span>🔄</span> Reset Filter
                        </a>
                    @endif
                    <button type="submit" class="btn btn-primary btn-sm" style="display: inline-flex; align-items: center; gap: 0.35rem;">
                        <span>🔍</span> Terapkan Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Main Events Table Panel -->
<div class="panel">
    <div class="panel-header">
        <div style="font-size: 0.9rem; color: #64748b;">
            Kelola data acara, status keaktifan, pengaturan tema, dan link generator tamu tiap klien.
        </div>
        <div style="display: flex; gap: 0.5rem; align-items: center;">
            <button type="button" onclick="exportTableToCSV('#eventsTable', 'daftar-acara-klien-{{ date('Ymd') }}.csv')" class="btn btn-secondary" title="Export tabel ke file CSV / Excel">
                <span>📥</span> Export CSV
            </button>
            <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
                <span>➕</span> Tambah Acara / Klien Baru
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table id="eventsTable" class="table">
            <thead>
                <tr>
                    <th style="width: 40px; text-align: center;">
                        <input type="checkbox" class="select-all-rows" title="Pilih Semua Baris" style="cursor: pointer;">
                    </th>
                    <th style="width: 50px;">#</th>
                    <th class="sortable">Nama Acara / Klien</th>
                    <th class="sortable">Status</th>
                    <th class="sortable">Slug URL</th>
                    <th class="sortable">Mempelai</th>
                    <th class="sortable">Tema</th>
                    <th class="sortable">Tanggal Acara</th>
                    <th class="sortable">Tamu &amp; Doa</th>
                    <th>Link Generator</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $index => $event)
                    <tr>
                        <td style="text-align: center;">
                            <input type="checkbox" class="row-checkbox" value="{{ $event->id }}" data-link="{{ url('/' . $event->slug) }}" style="cursor: pointer;">
                        </td>
                        <td>{{ $events->firstItem() + $index }}</td>
                        <td>
                            <div style="font-weight: 700; color: #1e293b;">{{ $event->client_name ?? ($event->groom_nickname . ' & ' . $event->bride_nickname) }}</div>
                            <span style="font-size: 0.75rem; color: #64748b; font-family: monospace;">{{ $event->client_code ?? ('CL-' . $event->id) }}</span>
                        </td>
                        <td>
                            @if($event->is_active)
                                <span class="badge" style="background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; font-size: 0.75rem; padding: 0.25rem 0.6rem; border-radius: 9999px;">
                                    🟢 Aktif
                                </span>
                            @else
                                <span class="badge" style="background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; font-size: 0.75rem; padding: 0.25rem 0.6rem; border-radius: 9999px;">
                                    🔴 Nonaktif
                                </span>
                            @endif
                            @if($event->has_cancelled_payment && !$event->payments_exists)
                                <small style="display:block;margin-top:.4rem;color:#b4233c">Pelunasan dibatalkan</small>
                            @endif
                        </td>
                        <td>
                            @if(!$event->is_active || $event->isExpired())
                                <span style="color:#64748b">Tautan ditutup</span>
                            @else
                            <a href="{{ url('/' . $event->slug) }}" target="_blank" style="color: #c59b4e; font-weight: 600; text-decoration: underline;">
                                /{{ $event->slug }}
                            </a>
                            @endif
                        </td>
                        <td>
                            <span style="font-weight: 600;">{{ $event->groom_nickname }}</span> &amp; <span style="font-weight: 600;">{{ $event->bride_nickname }}</span>
                        </td>
                        <td>
                            <span class="badge" style="background: #f8fafc; border: 1px solid #cbd5e1; color: #334155; font-size: 0.75rem; padding: 0.2rem 0.55rem; border-radius: 6px;">
                                🎨 {{ $event->theme_label }}
                            </span>
                            <a href="{{ route('admin.settings.index', ['event_id' => $event->id]) }}#tema" style="display:block; margin-top:6px; font-size:0.78rem; color:#4338ca; font-weight:600;">
                                Pilih tema
                            </a>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($event->wedding_date)->format('d M Y') }}</td>
                        <td>
                            <div style="display: flex; flex-direction: column; gap: 0.25rem;">
                                <span class="badge badge-group" style="width: fit-content;">{{ $event->guests_count }} Tamu</span>
                                <span class="badge badge-vip" style="width: fit-content;">{{ $event->wishes_count }} Doa</span>
                            </div>
                        </td>
                        <td>
                            <a href="{{ url('/generator/' . $event->slug) }}" target="_blank" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 4px; font-size: 0.8rem;">
                                <span>✨</span> Generator Tamu
                            </a>
                        </td>
                        <td style="text-align: right;">
                            <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                                <a href="{{ route('admin.events.edit', $event) }}" class="btn btn-secondary btn-sm" title="Edit Data Acara">
                                    ✏️ Edit
                                </a>
                                @if($events->total() > 1)
                                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST" onsubmit="return confirm('Hapus acara klien ini? PERINGATAN: Seluruh tamu dan doa milik acara ini akan ikut terhapus!')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" title="Hapus Acara">
                                            🗑️
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11" style="text-align: center; padding: 3rem 1.5rem; color: #94a3b8;">
                            <div style="font-size: 2rem; margin-bottom: 0.5rem;">🔍</div>
                            <div style="font-weight: 600; color: #64748b; font-size: 0.95rem; margin-bottom: 0.25rem;">Tidak ada acara klien yang sesuai dengan filter</div>
                            <p style="font-size: 0.8rem; margin: 0 0 1rem 0;">Coba ganti kata kunci pencarian atau reset filter untuk menampilkan semua acara.</p>
                            <a href="{{ route('admin.events.index') }}" class="btn btn-secondary btn-sm">
                                🔄 Reset Semua Filter
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($events->hasPages())
        <div style="padding: 1rem 1.5rem;">
            {{ $events->links() }}
        </div>
    @endif
</div>
@endsection

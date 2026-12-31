@extends('layouts.admin')

@section('title', 'Ucapan & Doa')
@section('page-title', 'Daftar Ucapan & Doa Restu')

@section('content')
<div class="panel">
    <div class="panel-header" style="flex-wrap: wrap; gap: 1rem;">
        <form method="GET" action="{{ route('admin.wishes.index') }}" class="filter-bar" style="flex-wrap: wrap;">
            <!-- Event Selector -->
            <select name="event_id" class="form-control" style="width: 220px; font-weight: 600; border-color: #4f46e5;" onchange="this.form.submit()">
                <option value="all" {{ !$selectedEventId || $selectedEventId === 'all' ? 'selected' : '' }}>🌐 Semua Klien Acara</option>
                @foreach($events as $ev)
                    <option value="{{ $ev->id }}" {{ $selectedEventId == $ev->id ? 'selected' : '' }}>
                        [{{ $ev->client_code ?? ('CL-' . $ev->id) }}] {{ $ev->client_name }}
                    </option>
                @endforeach
            </select>

            <input type="text" name="search" data-table-search="#wishesTable" value="{{ request('search') }}" placeholder="Cari nama pengirim / isi doa..." class="form-control" style="width: 260px;">
            <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
            @if(request()->hasAny(['search', 'event_id']))
                <a href="{{ route('admin.wishes.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            @endif
        </form>

        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button type="button" onclick="exportTableToCSV('#wishesTable', 'daftar-ucapan-doa-{{ date('Ymd') }}.csv')" class="btn btn-secondary" title="Export tabel ke file CSV / Excel">
                <span>📥</span> Export CSV
            </button>
            <span style="font-size: 0.9rem; color: #64748b;">
                Total: <strong>{{ $wishes->total() }}</strong> ucapan
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table id="wishesTable" class="table">
            <thead>
                <tr>
                    <th style="width: 40px; text-align: center;">
                        <input type="checkbox" class="select-all-rows" title="Pilih Semua Baris" style="cursor: pointer;">
                    </th>
                    <th style="width: 40px;">#</th>
                    <th class="sortable">Nama Pengirim</th>
                    @if(!$selectedEventId || $selectedEventId === 'all')
                        <th class="sortable">Klien / Acara</th>
                    @endif
                    <th class="sortable">Hubungan</th>
                    <th>Pesan Ucapan & Doa</th>
                    <th class="sortable">Waktu Dikirim</th>
                    <th class="sortable">Status Tampil</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($wishes as $index => $wish)
                    <tr>
                        <td style="text-align: center;">
                            <input type="checkbox" class="row-checkbox" value="{{ $wish->id }}" style="cursor: pointer;">
                        </td>
                        <td>{{ $wishes->firstItem() + $index }}</td>
                        <td><strong>{{ $wish->guest_name }}</strong></td>
                        @if(!$selectedEventId || $selectedEventId === 'all')
                            <td>
                                <span style="background: #eef2ff; color: #4f46e5; padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.75rem; font-weight: 600; display: inline-block;">
                                    {{ $wish->event->client_name ?? ('CL-' . $wish->event_id) }}
                                </span>
                            </td>
                        @endif
                        <td><span class="badge badge-group">{{ $wish->relationship ?? 'Tamu' }}</span></td>
                        <td style="max-width: 320px;">
                            <span style="font-style: italic; color: #334155;">"{{ $wish->message }}"</span>
                        </td>
                        <td><small style="color: #64748b;">{{ $wish->created_at->format('d M Y, H:i') }}</small></td>
                        <td>
                            <form action="{{ route('admin.wishes.toggle', $wish) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $wish->is_approved ? 'btn-success' : 'btn-secondary' }}" style="font-size: 0.75rem;">
                                    {{ $wish->is_approved ? '👁️ Tampil' : '🙈 Sembunyi' }}
                                </button>
                            </form>
                        </td>
                        <td style="text-align: right;">
                            <form action="{{ route('admin.wishes.destroy', $wish) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ucapan ini?')" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" title="Hapus">
                                    🗑️
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ (!$selectedEventId || $selectedEventId === 'all') ? 9 : 8 }}" style="text-align: center; padding: 3rem; color: #94a3b8;">
                            Belum ada ucapan & doa restu yang masuk dari para tamu.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($wishes->hasPages())
        <div style="padding: 1.25rem 1.5rem; border-top: 1px solid #e2e8f0;">
            {{ $wishes->links() }}
        </div>
    @endif
</div>
@endsection


@extends('layouts.admin')

@section('title', 'Manajemen Acara & Klien')
@section('page-title', 'Daftar Acara / Klien Pengantin')

@section('content')
<div class="panel">
    <div class="panel-header">
        <div style="font-size: 0.9rem; color: #64748b;">
            Setiap klien memiliki <strong>Daftar Tamu</strong>, <strong>Link Generator</strong>, dan <strong>Halaman Undangan</strong> masing-masing.
        </div>
        <a href="{{ route('admin.events.create') }}" class="btn btn-primary">
            <span>➕</span> Tambah Acara / Klien Baru
        </a>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 50px;">#</th>
                    <th>Nama Acara / Klien</th>
                    <th>Slug URL</th>
                    <th>Mempelai</th>
                    <th>Tanggal Acara</th>
                    <th>Total Tamu</th>
                    <th>Total Doa</th>
                    <th>Link Generator Tamu</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($events as $index => $event)
                    <tr>
                        <td>{{ $events->firstItem() + $index }}</td>
                        <td>
                            <div style="font-weight: 700; color: #1e293b;">{{ $event->client_name ?? ($event->groom_nickname . ' & ' . $event->bride_nickname) }}</div>
                            <span style="font-size: 0.75rem; color: #64748b; font-family: monospace;">{{ $event->client_code ?? ('CL-' . $event->id) }}</span>
                        </td>
                        <td>
                            <a href="{{ url('/' . $event->slug) }}" target="_blank" style="color: #c59b4e; font-weight: 600; text-decoration: underline;">
                                /{{ $event->slug }}
                            </a>
                        </td>
                        <td>
                            <span style="font-weight: 600;">{{ $event->groom_nickname }}</span> &amp; <span style="font-weight: 600;">{{ $event->bride_nickname }}</span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($event->wedding_date)->format('d M Y') }}</td>
                        <td>
                            <span class="badge badge-group">{{ $event->guests_count }} Tamu</span>
                        </td>
                        <td>
                            <span class="badge badge-vip">{{ $event->wishes_count }} Doa</span>
                        </td>
                        <td>
                            <a href="{{ url('/generator/' . $event->slug) }}" target="_blank" class="btn btn-secondary btn-sm" style="display: inline-flex; align-items: center; gap: 4px;">
                                <span>✨</span> Buka Studio Generator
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
                        <td colspan="9" style="text-align: center; padding: 2rem; color: #94a3b8;">
                            Belum ada acara klien. Klik tombol di atas untuk membuat acara pengantin baru.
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

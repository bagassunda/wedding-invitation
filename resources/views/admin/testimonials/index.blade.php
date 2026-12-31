@extends('layouts.admin')

@section('title', 'Moderasi Testimoni & Ulasan Klien')
@section('page-title', 'Moderasi Testimoni & Ulasan Klien')

@section('content')
<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;">
    <div>
        <h2 style="font-size: 1.25rem; font-weight: 700; color: #1e293b; margin: 0 0 0.25rem 0;">
            💬 Ulasan & Testimoni Pasangan Pengantin
        </h2>
        <p style="color: #64748b; font-size: 0.85rem; margin: 0;">
            Pilih dan moderasi ulasan positif dari klien untuk ditampilkan di halaman depan promosi (/pricing). Ulasan yang dikirim oleh klien melalui formulir web akan menunggu persetujuan admin.
        </p>
    </div>
    <div style="display: flex; gap: 0.75rem; align-items: center;">
        <a href="{{ route('pricing') }}#testimonials" target="_blank" class="btn btn-secondary" style="display: inline-flex; align-items: center; gap: 0.5rem;">
            <span>🌐</span>
            <span>Lihat di Web Promosi</span>
            <span style="font-size: 0.75rem; opacity: 0.7;">↗</span>
        </a>
        <button type="button" class="btn btn-primary" onclick="openAddModal()" style="display: inline-flex; align-items: center; gap: 0.5rem;">
            <span>➕</span>
            <span>Tambah Testimoni Manual</span>
        </button>
    </div>
</div>

<!-- STATS SUMMARY CARDS -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1.5rem;">
    <div class="panel" style="padding: 1.25rem; display: flex; align-items: center; gap: 1rem; border-left: 4px solid #4f46e5;">
        <div style="width: 44px; height: 44px; border-radius: 10px; background: #eef2ff; color: #4f46e5; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
            💬
        </div>
        <div>
            <div style="font-size: 0.8rem; color: #64748b; font-weight: 600; text-transform: uppercase;">Total Ulasan</div>
            <div style="font-size: 1.5rem; font-weight: 800; color: #1e293b;">{{ $stats['total'] ?? 0 }}</div>
        </div>
    </div>

    <div class="panel" style="padding: 1.25rem; display: flex; align-items: center; gap: 1rem; border-left: 4px solid #10b981;">
        <div style="width: 44px; height: 44px; border-radius: 10px; background: #ecfdf5; color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
            ✅
        </div>
        <div>
            <div style="font-size: 0.8rem; color: #64748b; font-weight: 600; text-transform: uppercase;">Disetujui (Tampil)</div>
            <div style="font-size: 1.5rem; font-weight: 800; color: #065f46;">{{ $stats['approved'] ?? 0 }}</div>
        </div>
    </div>

    <div class="panel" style="padding: 1.25rem; display: flex; align-items: center; gap: 1rem; border-left: 4px solid #f59e0b;">
        <div style="width: 44px; height: 44px; border-radius: 10px; background: #fffbeb; color: #f59e0b; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
            ⏳
        </div>
        <div>
            <div style="font-size: 0.8rem; color: #64748b; font-weight: 600; text-transform: uppercase;">Menunggu Moderasi</div>
            <div style="font-size: 1.5rem; font-weight: 800; color: #b45309;">{{ $stats['pending'] ?? 0 }}</div>
        </div>
    </div>

    <div class="panel" style="padding: 1.25rem; display: flex; align-items: center; gap: 1rem; border-left: 4px solid #ec4899;">
        <div style="width: 44px; height: 44px; border-radius: 10px; background: #fdf2f8; color: #ec4899; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
            ⭐
        </div>
        <div>
            <div style="font-size: 0.8rem; color: #64748b; font-weight: 600; text-transform: uppercase;">Ulasan Sorotan</div>
            <div style="font-size: 1.5rem; font-weight: 800; color: #be185d;">{{ $stats['featured'] ?? 0 }}</div>
        </div>
    </div>
</div>

<!-- MAIN LIST PANEL -->
<div class="panel">
    <div class="panel-header" style="flex-wrap: wrap; gap: 1rem; justify-content: space-between;">
        <!-- Filters -->
        <form method="GET" action="{{ route('admin.testimonials.index') }}" class="filter-bar" style="flex-wrap: wrap;">
            <select name="status" class="form-control" style="width: 180px;" onchange="this.form.submit()">
                <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>🔍 Semua Status</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>✅ Disetujui (Publik)</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>⏳ Menunggu Review</option>
                <option value="featured" {{ request('status') === 'featured' ? 'selected' : '' }}>⭐ Sorotan (Featured)</option>
            </select>

            <input type="text" name="q" data-table-search="#testimonialsTable" value="{{ request('q') }}" placeholder="Cari nama pasangan / ulasan..." class="form-control" style="width: 240px;">
            <button type="submit" class="btn btn-secondary btn-sm">Cari</button>
            @if(request()->hasAny(['q', 'status']) && (request('status') !== 'all' || request('q')))
                <a href="{{ route('admin.testimonials.index') }}" class="btn btn-secondary btn-sm">Reset</a>
            @endif
        </form>

        <div style="display: flex; gap: 0.75rem; align-items: center;">
            <button type="button" onclick="exportTableToCSV('#testimonialsTable', 'daftar-testimoni-{{ date('Ymd') }}.csv')" class="btn btn-secondary" title="Export tabel ke file CSV / Excel">
                <span>📥</span> Export CSV
            </button>
            <span style="font-size: 0.85rem; color: #64748b;">
                Menampilkan <strong>{{ $testimonials->count() }}</strong> dari <strong>{{ $testimonials->total() }}</strong> testimoni
            </span>
        </div>
    </div>

    <div class="table-responsive">
        <table id="testimonialsTable" class="table">
            <thead>
                <tr>
                    <th style="width: 40px;">#</th>
                    <th class="sortable">Pasangan Klien</th>
                    <th class="sortable">Kota / Asal</th>
                    <th class="sortable">Paket / Edisi</th>
                    <th class="sortable">Rating</th>
                    <th>Isi Ulasan & Feedback</th>
                    <th class="sortable">Waktu Masuk</th>
                    <th class="sortable" style="text-align: center;">Tampil Publik</th>
                    <th class="sortable" style="text-align: center;">Sorotan</th>
                    <th style="text-align: right; width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($testimonials as $index => $item)
                    <tr style="{{ !$item->is_approved ? 'background: #fffdf5;' : '' }}">
                        <td>{{ $testimonials->firstItem() + $index }}</td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 0.75rem;">
                                <div style="width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, #6366f1, #8b5cf6); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem; flex-shrink: 0;">
                                    {{ $item->initials }}
                                </div>
                                <div>
                                    <strong style="color: #1e293b; display: block;">{{ $item->names }}</strong>
                                    <small style="color: #64748b;">ID: #{{ $item->id }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span style="color: #475569; font-size: 0.85rem;">{{ $item->wedding_city ?? 'Indonesia' }}</span>
                        </td>
                        <td>
                            <span class="badge" style="background: #eef2ff; color: #4338ca; border: 1px solid #c7d2fe;">
                                {{ $item->package_used ?? '—' }}
                            </span>
                        </td>
                        <td>
                            <div style="color: #f59e0b; font-size: 0.95rem; white-space: nowrap;">
                                @for($i = 1; $i <= 5; $i++)
                                    {{ $i <= $item->rating ? '★' : '☆' }}
                                @endfor
                                <span style="color: #64748b; font-size: 0.75rem; margin-left: 0.2rem;">({{ $item->rating }}/5)</span>
                            </div>
                        </td>
                        <td style="max-width: 340px;">
                            <div style="font-size: 0.85rem; color: #334155; line-height: 1.4; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;" title="{{ $item->message }}">
                                "{{ $item->message }}"
                            </div>
                        </td>
                        <td>
                            <small style="color: #64748b; white-space: nowrap;">
                                {{ $item->created_at ? $item->created_at->format('d M Y, H:i') : '-' }}
                            </small>
                        </td>
                        <td style="text-align: center;">
                            <form action="{{ route('admin.testimonials.toggle_approval', $item) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $item->is_approved ? 'btn-success' : 'btn-secondary' }}" style="font-size: 0.75rem; padding: 0.3rem 0.65rem; border-radius: 20px; font-weight: 600;" title="Klik untuk ubah status tampil publik">
                                    {{ $item->is_approved ? '✅ Disetujui' : '⏳ Pending' }}
                                </button>
                            </form>
                        </td>
                        <td style="text-align: center;">
                            <form action="{{ route('admin.testimonials.toggle_featured', $item) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm" style="font-size: 0.75rem; padding: 0.3rem 0.65rem; border-radius: 20px; font-weight: 600; {{ $item->is_featured ? 'background: #fdf2f8; color: #db2777; border: 1px solid #fbcfe8;' : 'background: #f1f5f9; color: #64748b; border: 1px solid #cbd5e1;' }}" title="Klik untuk ubah sorotan">
                                    {{ $item->is_featured ? '⭐ Sorotan' : '☆ Standar' }}
                                </button>
                            </form>
                        </td>
                        <td style="text-align: right; white-space: nowrap;">
                            <button type="button" class="btn btn-secondary btn-sm" onclick='openEditModal(@json($item))' title="Edit Testimoni">
                                ✏️
                            </button>
                            <form action="{{ route('admin.testimonials.destroy', $item) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus ulasan dari {{ addslashes($item->names) }}?')" style="display:inline;">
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
                        <td colspan="10" style="text-align: center; padding: 3.5rem 1rem; color: #94a3b8;">
                            <div style="font-size: 2.5rem; margin-bottom: 0.75rem;">💬</div>
                            <div style="font-weight: 600; color: #475569; font-size: 1rem; margin-bottom: 0.25rem;">Belum ada data testimoni klien</div>
                            <p style="font-size: 0.85rem; margin: 0;">Klien yang mengisi form ulasan di halaman promosi akan muncul di sini untuk Anda moderasi.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($testimonials->hasPages())
        <div style="padding: 1.25rem 1.5rem; border-top: 1px solid #e2e8f0;">
            {{ $testimonials->links() }}
        </div>
    @endif
</div>

<!-- MODAL TAMBAH TESTIMONI MANUAL -->
<div id="addModal" class="modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 1rem;">
    <div class="panel" style="width: 100%; max-width: 540px; max-height: 90vh; overflow-y: auto; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); border-radius: 16px; margin: auto;">
        <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding: 1.25rem 1.5rem;">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span style="font-size: 1.25rem;">➕</span>
                <h3 class="panel-title" style="margin: 0; font-size: 1.1rem; font-weight: 700;">Tambah Testimoni Manual</h3>
            </div>
            <button type="button" onclick="closeAddModal()" style="background: none; border: none; font-size: 1.5rem; color: #94a3b8; cursor: pointer; line-height: 1;">&times;</button>
        </div>
        <form action="{{ route('admin.testimonials.store') }}" method="POST" style="padding: 1.5rem;">
            @csrf
            <div class="form-group" style="margin-bottom: 1.25rem;">
                <label class="form-label" style="font-weight: 600; color: #334155; margin-bottom: 0.4rem; display: block;">
                    Nama Pasangan Pengantin <span style="color: #ef4444;">*</span>
                </label>
                <input type="text" name="names" class="form-control" required placeholder="Contoh: Rian & Amanda">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.25rem;">
                <div class="form-group">
                    <label class="form-label" style="font-weight: 600; color: #334155; margin-bottom: 0.4rem; display: block;">
                        Kota / Domisili
                    </label>
                    <input type="text" name="wedding_city" class="form-control" placeholder="Contoh: Jakarta Selatan">
                </div>

                <div class="form-group">
                    <label class="form-label" style="font-weight: 600; color: #334155; margin-bottom: 0.4rem; display: block;">
                        Paket / Edisi Tema
                    </label>
                    <select name="package_used" class="form-control">
                        <option value="">Tanpa paket</option>
                        @foreach($packages as $package)
                            <option value="{{ $package->name }}">{{ $package->name }}{{ $package->is_active ? '' : ' (nonaktif)' }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 1.25rem;">
                <label class="form-label" style="font-weight: 600; color: #334155; margin-bottom: 0.4rem; display: block;">
                    Rating Kepuasan <span style="color: #ef4444;">*</span>
                </label>
                <select name="rating" class="form-control" required>
                    <option value="5" selected>⭐⭐⭐⭐⭐ (5 Bintang - Sangat Puas)</option>
                    <option value="4">⭐⭐⭐⭐ (4 Bintang - Puas)</option>
                    <option value="3">⭐⭐⭐ (3 Bintang - Cukup)</option>
                    <option value="2">⭐⭐ (2 Bintang - Kurang)</option>
                    <option value="1">⭐ (1 Bintang - Kecewa)</option>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 1.25rem;">
                <label class="form-label" style="font-weight: 600; color: #334155; margin-bottom: 0.4rem; display: block;">
                    Isi Pesan Ulasan & Pengalaman <span style="color: #ef4444;">*</span>
                </label>
                <textarea name="message" rows="4" class="form-control" required placeholder="Tuliskan ulasan pengalaman klien memakai undangan digital..."></textarea>
            </div>

            <div style="display: flex; gap: 1.5rem; margin-bottom: 1.5rem; padding: 0.75rem 1rem; background: #f8fafc; border-radius: 8px;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-size: 0.9rem; font-weight: 600; color: #1e293b;">
                    <input type="checkbox" name="is_approved" value="1" checked style="width: 18px; height: 18px; accent-color: #4f46e5;">
                    <span>Langsung Setujui (Tampil Publik)</span>
                </label>
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-size: 0.9rem; font-weight: 600; color: #be185d;">
                    <input type="checkbox" name="is_featured" value="1" style="width: 18px; height: 18px; accent-color: #ec4899;">
                    <span>Jadikan Sorotan (⭐ Featured)</span>
                </label>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem;">
                <button type="button" onclick="closeAddModal()" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Testimoni</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT TESTIMONI -->
<div id="editModal" class="modal-backdrop" style="display: none; position: fixed; inset: 0; background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(4px); z-index: 9999; align-items: center; justify-content: center; padding: 1rem;">
    <div class="panel" style="width: 100%; max-width: 540px; max-height: 90vh; overflow-y: auto; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); border-radius: 16px; margin: auto;">
        <div class="panel-header" style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e2e8f0; padding: 1.25rem 1.5rem;">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span style="font-size: 1.25rem;">✏️</span>
                <h3 class="panel-title" style="margin: 0; font-size: 1.1rem; font-weight: 700;">Edit Ulasan Klien</h3>
            </div>
            <button type="button" onclick="closeEditModal()" style="background: none; border: none; font-size: 1.5rem; color: #94a3b8; cursor: pointer; line-height: 1;">&times;</button>
        </div>
        <form id="editForm" method="POST" style="padding: 1.5rem;">
            @csrf
            @method('PUT')
            <div class="form-group" style="margin-bottom: 1.25rem;">
                <label class="form-label" style="font-weight: 600; color: #334155; margin-bottom: 0.4rem; display: block;">
                    Nama Pasangan Pengantin <span style="color: #ef4444;">*</span>
                </label>
                <input type="text" id="edit_names" name="names" class="form-control" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.25rem;">
                <div class="form-group">
                    <label class="form-label" style="font-weight: 600; color: #334155; margin-bottom: 0.4rem; display: block;">
                        Kota / Domisili
                    </label>
                    <input type="text" id="edit_wedding_city" name="wedding_city" class="form-control" placeholder="Contoh: Bandung">
                </div>

                <div class="form-group">
                    <label class="form-label" style="font-weight: 600; color: #334155; margin-bottom: 0.4rem; display: block;">
                        Paket / Edisi Tema
                    </label>
                    <input type="text" id="edit_package_used" name="package_used" class="form-control" list="review-packages" maxlength="100">
                    <datalist id="review-packages">
                        @foreach($packages as $package)
                            <option value="{{ $package->name }}"></option>
                        @endforeach
                    </datalist>
                </div>
            </div>

            <div class="form-group" style="margin-bottom: 1.25rem;">
                <label class="form-label" style="font-weight: 600; color: #334155; margin-bottom: 0.4rem; display: block;">
                    Rating Kepuasan <span style="color: #ef4444;">*</span>
                </label>
                <select id="edit_rating" name="rating" class="form-control" required>
                    <option value="5">⭐⭐⭐⭐⭐ (5 Bintang - Sangat Puas)</option>
                    <option value="4">⭐⭐⭐⭐ (4 Bintang - Puas)</option>
                    <option value="3">⭐⭐⭐ (3 Bintang - Cukup)</option>
                    <option value="2">⭐⭐ (2 Bintang - Kurang)</option>
                    <option value="1">⭐ (1 Bintang - Kecewa)</option>
                </select>
            </div>

            <div class="form-group" style="margin-bottom: 1.25rem;">
                <label class="form-label" style="font-weight: 600; color: #334155; margin-bottom: 0.4rem; display: block;">
                    Isi Pesan Ulasan & Pengalaman <span style="color: #ef4444;">*</span>
                </label>
                <textarea id="edit_message" name="message" rows="4" class="form-control" required></textarea>
            </div>

            <div style="display: flex; gap: 1.5rem; margin-bottom: 1.5rem; padding: 0.75rem 1rem; background: #f8fafc; border-radius: 8px;">
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-size: 0.9rem; font-weight: 600; color: #1e293b;">
                    <input type="checkbox" id="edit_is_approved" name="is_approved" value="1" style="width: 18px; height: 18px; accent-color: #4f46e5;">
                    <span>Disetujui (Tampil Publik)</span>
                </label>
                <label style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; font-size: 0.9rem; font-weight: 600; color: #be185d;">
                    <input type="checkbox" id="edit_is_featured" name="is_featured" value="1" style="width: 18px; height: 18px; accent-color: #ec4899;">
                    <span>Jadikan Sorotan (⭐ Featured)</span>
                </label>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.75rem;">
                <button type="button" onclick="closeEditModal()" class="btn btn-secondary">Batal</button>
                <button type="submit" class="btn btn-primary">Update Testimoni</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openAddModal() {
        document.getElementById('addModal').style.display = 'flex';
    }

    function closeAddModal() {
        document.getElementById('addModal').style.display = 'none';
    }

    function openEditModal(data) {
        const form = document.getElementById('editForm');
        form.action = @js(route('admin.testimonials.update', '__ID__')).replace('__ID__', data.id);

        document.getElementById('edit_names').value = data.names || '';
        document.getElementById('edit_wedding_city').value = data.wedding_city || '';
        document.getElementById('edit_package_used').value = data.package_used || '';
        document.getElementById('edit_rating').value = data.rating || 5;
        document.getElementById('edit_message').value = data.message || '';
        document.getElementById('edit_is_approved').checked = !!data.is_approved;
        document.getElementById('edit_is_featured').checked = !!data.is_featured;

        document.getElementById('editModal').style.display = 'flex';
    }

    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }

    // Close modal on click outside
    window.addEventListener('click', function(e) {
        if (e.target.classList.contains('modal-backdrop')) {
            e.target.style.display = 'none';
        }
    });
</script>
@endpush

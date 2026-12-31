@extends('layouts.admin')

@section('title', 'Laporan Pendapatan')
@section('page-title', 'Laporan Pendapatan')

@push('styles')
<style>
    .report { display:grid; grid-template-columns:minmax(0,1fr); gap:20px; color:#17263b; font-size:14px; }
    .report h2 { font-size:1.18rem; letter-spacing:-.025em; margin:0; }
    .report p,.report small { color:#58697f; font-size:13px; line-height:1.65; margin:4px 0 0; }
    .report small { display:block; font-size:12px; }
    .report-panel { background:white; border:1px solid #dee5ed; border-radius:15px; padding:20px; }
    .report-line { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:14px; }
    .report .controls { display:flex; flex-wrap:wrap; align-items:end; gap:10px; }
    .report label { display:grid; gap:6px; font-size:12px; font-weight:600; min-width:0; }
    .report .btn { min-height:39px; }
    .report .form-control { min-width:0; height:39px; }
    .totals { display:grid; grid-template-columns:1.45fr 1fr 1fr; gap:14px; }
    .totals article { display:grid; align-content:start; gap:8px; }
    .totals strong { font-size:clamp(21px,2vw,30px); font-variant-numeric:tabular-nums; letter-spacing:-.04em; }
    .totals article:first-child { background:#143f39; color:#fff; border-color:#143f39; }
    .totals article:first-child small { color:#c2e6db; }
    .report summary { cursor:pointer; font-weight:700; color:#4338ca; }
    .report-entry { display:grid; grid-template-columns:repeat(2,minmax(0,1fr)); gap:16px; margin-top:18px; }
    .report .span { grid-column:1/-1; }
    .report .amount { text-align:right; white-space:nowrap; font-variant-numeric:tabular-nums; font-weight:700; }
    .report-history { padding:0; overflow:hidden; }
    .report-history .report-line { padding:20px; }
    .report-history td { min-width:104px; overflow-wrap:anywhere; }
    .report-history .void { cursor:pointer; color:#b4233c; font:inherit; font-size:12px; background:none; border:none; }
    .report .empty { text-align:center; padding:40px 18px; }
    @media(max-width:860px) {
        .totals { grid-template-columns:repeat(2,minmax(0,1fr)); gap:10px; }
        .totals article:first-child { grid-column:1/-1; }
        .report-panel:not(.report-history) { padding:15px; }
        .report-entry { grid-template-columns:minmax(0,1fr); }
        .report .controls label { flex:1 1 138px; }
    }
</style>
@endpush

@section('content')
<div class="report">
    @if($errors->any())
        <div role="alert" class="alert alert-danger">{{ $errors->first() }}</div>
    @endif
    <div class="report-line">
        <div>
            <h2>Pelanggan &amp; pembayaran</h2>
            <p>Harga mengikuti paket tema setiap acara. Pelunasan yang dibatalkan tidak dihitung sebagai pendapatan.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.reports.download', $filters) }}">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 3v12m-5-5 5 5 5-5M4 15v5h16v-5"/></svg>
            Unduh laporan CSV
        </a>
    </div>

    <form class="report-panel report-line" action="{{ route('admin.reports.index') }}" method="GET">
        <div class="controls">
            <label>Dari tanggal<input type="date" class="form-control" name="from" value="{{ $from }}"></label>
            <label>Sampai tanggal<input type="date" class="form-control" name="to" value="{{ $to }}"></label>
            <button class="btn btn-secondary">Terapkan</button>
        </div>
        <div class="controls">
            <a href="{{ route('admin.reports.index', ['from' => substr($today, 0, 8).'01', 'to' => $today]) }}" class="btn btn-secondary">Bulan ini</a>
            <a href="{{ route('admin.reports.index') }}" class="btn btn-secondary">Semua waktu</a>
        </div>
    </form>

    <div class="totals">
        <article class="report-panel">
            Pendapatan diterima
            <strong>Rp {{ number_format($summary->revenue, 0, ',', '.') }}</strong>
            <small>Berdasarkan tanggal pembayaran</small>
        </article>
        <article class="report-panel">
            Pelanggan
            <strong>{{ number_format($summary->customers, 0, ',', '.') }}</strong>
            <small>Acara yang sudah membayar</small>
        </article>
        <article class="report-panel">
            Transaksi
            <strong>{{ number_format($summary->transactions, 0, ',', '.') }}</strong>
            <small>Di luar pembatalan</small>
        </article>
    </div>

    <details class="report-panel" @if(old('submission_id') || !$summary->transactions) open @endif>
        <summary>Catat pelunasan</summary>
        @if($options->isEmpty())
            <p>Tidak ada acara yang perlu dilunasi. <a href="{{ route('admin.events.create') }}">Tambahkan klien</a></p>
        @else
            @if($options->contains('amount', null))
                <p>Untuk acara tanpa harga, tetapkan harga paket di pengaturan paket terlebih dahulu.</p>
            @endif
            <form action="{{ route('admin.reports.store') }}" method="POST" class="report-entry">
                @csrf
                <input type="hidden" name="submission_id" value="{{ old('submission_id', (string) \Illuminate\Support\Str::uuid()) }}">
                <label class="span">Pelanggan
                    <select class="form-control" name="event_id" id="payment-client" required>
                        <option value="">Pilih acara pelanggan</option>
                        @foreach($options as $option)
                            <option value="{{ $option['id'] }}" @selected(old('event_id') == $option['id'])
                                @disabled(!$option['amount']) data-price="{{ $option['price'] }}" data-info="{{ $option['info'] }}">
                                {{ $option['label'] }} · {{ $option['price'] }}
                            </option>
                        @endforeach
                    </select>
                    <small id="package-info" aria-live="polite"></small>
                </label>
                <label>Tanggal pembayaran
                    <input class="form-control" name="paid_on" type="date" value="{{ old('paid_on', $today) }}" max="{{ $today }}" required>
                </label>
                <label>Nominal pelunasan
                    <output id="package-price" for="payment-client" style="color:#143f39;font-size:1.3rem;line-height:39px;font-variant-numeric:tabular-nums">—</output>
                </label>
                <label class="span">Catatan (opsional)
                    <input class="form-control" name="note" maxlength="255" value="{{ old('note') }}" placeholder="Misalnya transfer bank">
                </label>
                <div class="span report-line">
                    <p>Konfirmasi setelah pembayaran penuh diterima.</p>
                    <button class="btn btn-primary">Konfirmasi pelunasan</button>
                </div>
            </form>
        @endif
    </details>

    <section class="report-panel report-history">
        <div class="report-line">
            <h2>Riwayat pembayaran</h2>
            <small>{{ $from || $to ? ($from ?: 'Awal').' — '.($to ?: 'Sekarang') : 'Semua waktu' }}</small>
        </div>
        @if($payments->isEmpty())
            <div class="empty">
                <strong>Belum ada pembayaran dalam periode ini</strong>
                <p>Transaksi akan muncul setelah Anda mencatat pembayaran pelanggan.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Tanggal</th><th>Pelanggan</th><th>Paket &amp; tema</th><th>Catatan</th><th class="amount">Diterima</th><th>Aksi</th></tr></thead>
                    <tbody>
                    @foreach($payments as $payment)
                        <tr>
                            <td>{{ $payment->paid_on->format('d/m/Y') }}</td>
                            <td>{{ $payment->client_name }}<small>Acara #{{ $payment->event_id }}</small></td>
                            <td>{{ $payment->package_name }}<small>{{ $payment->theme_name }}</small></td>
                            <td>{{ $payment->note ?? '—' }}</td>
                            <td class="amount">
                                @if($payment->trashed())<s>@endif
                                Rp {{ number_format($payment->amount, 0, ',', '.') }}
                                @if($payment->trashed())</s>@endif
                            </td>
                            <td>
                                @if($payment->trashed())
                                    <small style="color:#b4233c">Pelunasan dibatalkan</small>
                                @else
                                <form method="POST" action="{{ route('admin.reports.destroy', $payment) }}" onsubmit="return confirm('Batalkan pelunasan? Tautan undangan akan ditutup dan pendapatan dikurangi.');">
                                    @csrf
                                    @method('DELETE')
                                    <button class="void" type="submit">Batalkan</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            @if($payments->hasPages())
                <nav class="report-line">
                    @if($payments->previousPageUrl()) <a class="btn btn-secondary" href="{{ $payments->previousPageUrl() }}">Sebelumnya</a> @endif
                    <small>Halaman {{ $payments->currentPage() }} dari {{ $payments->lastPage() }}</small>
                    @if($payments->nextPageUrl()) <a class="btn btn-secondary" href="{{ $payments->nextPageUrl() }}">Berikutnya</a> @endif
                </nav>
            @endif
        @endif
    </section>
</div>
@endsection

@push('scripts')
<script>
    const paymentClient = document.getElementById('payment-client');
    if (paymentClient) {
        function updatePackageInfo() {
            const selected = paymentClient.selectedOptions[0]?.dataset;
            document.getElementById('package-info').textContent = selected?.info || '';
            document.getElementById('package-price').textContent = selected?.price || '—';
        }
        paymentClient.addEventListener('change', updatePackageInfo);
        updatePackageInfo();
    }
</script>
@endpush

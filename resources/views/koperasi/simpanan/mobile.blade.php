<style>
    .mobile-savings {
        --brand: {{ $general_setting->theme_color_1 ?? $pengaturan->theme_color_1 ?? '#0a5c41' }};
        padding: 14px; font-size: 13px; font-variant-numeric: tabular-nums;
    }
    .mobile-savings section { border-radius: 12px; margin-bottom: 14px; background: white; color: #0f172a; border: 1px solid #e2e8f0 }
    .mobile-savings header { background: var(--brand); color: white; padding: 16px; border-radius: 12px; margin-bottom: 14px }
    .mobile-savings .saving-row { display: flex; align-items: center; justify-content: space-between; gap: 10px; padding: 12px; color: inherit }
    .mobile-savings .saving-row + .saving-row { border-top: 1px solid #e2e8f0 }
    .mobile-savings nav { display: flex; align-items: center; gap: 10px }
    .mobile-savings nav a { color: white; font-size: 21px }
    .mobile-savings small { display: block; opacity: .8 }
    .mobile-savings strong { white-space: nowrap }
    .mobile-savings h2 { color: inherit; font-size: 14px; font-weight: bold }
    .dark .mobile-savings section, .dark-mode .mobile-savings section { background: #0f172a; color: white; border-color: #334155 }
</style>
<div class="mobile-savings">
    <header>
        <nav>
            <a href="{{ url()->previous() }}" aria-label="Kembali"><ion-icon name="arrow-back-outline"></ion-icon></a>
            <b style="flex:1">{{ $label }}</b>
            <a href="/proseslogout" aria-label="Keluar"><ion-icon name="exit-outline"></ion-icon></a>
        </nav>
        @if($overview)
            <small>{{ $karyawan->nama_jabatan }} · {{ $karyawan->nama_unit }}</small>
        @endif
        <div style="margin-top:16px">{{ $overview ? 'Total simpanan' : 'Saldo saat ini' }}</div>
        <strong style="font-size:22px">Rp {{ formatRupiah($amount) }}</strong>
    </header>
    @if($overview)
        <h2>Saldo per jenis simpanan</h2>
        <section>
            @forelse($saldo_simpanan as $s)
                <a class="saving-row" href="{{ route('simpanan.mutasi', Crypt::encrypt($s->kode_simpanan)) }}">
                    <span>{{ $s->jenis_simpanan }}<small>{{ $s->kode_simpanan }}</small></span>
                    <strong>Rp {{ formatRupiah($s->jumlah) }} ›</strong>
                </a>
            @empty
                <div class="saving-row">Belum ada saldo simpanan.</div>
            @endforelse
        </section>
    @endif
    <h2>Transaksi terbaru</h2>
    <section>
        @forelse($mutasi as $d)
            @php($deposit = in_array($d->jenis_transaksi, ['D','S']))
            <div class="saving-row">
                <span>{{ $deposit ? 'Setoran' : 'Penarikan' }} {{ $overview ? $d->jenis_simpanan : '' }}<small>{{ DateToIndo($d->tanggal) }}</small></span>
                <strong class="{{ $deposit ? 'text-success' : 'text-danger' }}">{{ $deposit ? '+' : '−' }} Rp {{ formatRupiah($d->jumlah) }}</strong>
            </div>
        @empty
            <div class="saving-row">Belum ada transaksi.</div>
        @endforelse
    </section>
</div>

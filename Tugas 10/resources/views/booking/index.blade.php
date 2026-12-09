@extends('layouts.customer')

@section('title', 'Booking Lapangan - UnBad Hall')

@section('content')
<div class="mx-auto max-w-3xl px-5 pb-32 pt-5">

    <div class="flex items-center justify-between">
        <a href="{{ route('beranda') }}" aria-label="Kembali"
           class="flex h-10 w-10 items-center justify-center rounded-full bg-white text-brand-900 shadow-sm">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round" class="h-5 w-5"><path d="m15 18-6-6 6-6"/></svg>
        </a>
        <span class="text-lg font-bold text-brand-900">UnBad Hall</span>
        <span class="w-10"></span>
    </div>

    <h1 class="mt-6 text-3xl font-extrabold text-brand-950">Booking Lapangan</h1>
    <p class="mt-1 text-slate-500">Pilih lapangan dan waktu yang tersedia</p>
        @if (session('gagal'))
            <div class="mt-4 rounded-2xl bg-red-50 p-4 text-sm font-medium text-red-700">{{ session('gagal') }}</div>
        @endif

    @if ($daftarLapangan->isEmpty())
        <p class="mt-6 rounded-2xl bg-white p-5 text-slate-500">Lapangan belum tersedia.</p>
    @else

    <form method="GET" action="{{ route('booking') }}" class="mt-6">
        <input type="hidden" name="lapangan" value="{{ $lapangan->id }}">
        <label for="tanggal" class="text-sm font-semibold text-brand-950">Pilih Tanggal</label>
        <input type="date" id="tanggal" name="tanggal"
               value="{{ $tanggal->toDateString() }}"
               min="{{ $minTanggal }}" max="{{ $maksTanggal }}"
               onchange="this.form.submit()"
               class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 font-medium text-slate-800 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-200">
    </form>

    <h2 class="mt-6 text-sm font-semibold text-brand-950">Pilih Lapangan</h2>
    <div class="mt-2 grid grid-cols-2 gap-3 md:grid-cols-4">
        @foreach ($daftarLapangan as $l)
            @php $aktif = $l->id === $lapangan->id; @endphp
            <a href="{{ route('booking', ['tanggal' => $tanggal->toDateString(), 'lapangan' => $l->id]) }}"
               class="overflow-hidden rounded-2xl bg-white shadow-sm ring-2 transition
                      {{ $aktif ? 'ring-brand-700' : 'ring-transparent hover:ring-brand-200' }}">
                <div class="relative">
                    <img src="{{ $l->foto ? asset('storage/'.$l->foto) : asset('images/lapangan.jpeg') }}"
                         alt="{{ $l->nama }}" class="h-24 w-full object-cover">
                    <span class="absolute left-2 top-2 rounded-full bg-white px-2.5 py-0.5 text-xs font-semibold">{{ $l->nama }}</span>
                </div>
                <div class="flex items-center gap-2 px-3 py-2 text-xs font-medium text-brand-700">
                    <span class="h-2 w-2 rounded-full bg-brand-500"></span>
                    {{ $aktif ? 'Dipilih' : 'Pilih' }}
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-8">
        <h2 class="text-sm font-semibold text-brand-950">
            Pilih Jam <span class="font-normal text-slate-500">(berurutan, maksimal {{ $maksJam }} jam)</span>
        </h2>
    </div>

    @if ($slot->isEmpty())
        <p class="mt-3 rounded-2xl bg-white p-5 text-slate-500">Jadwal untuk tanggal ini belum tersedia.</p>
    @else
        <form id="form-slot" method="GET" action="{{ url('/booking/data') }}"
              data-harga="{{ (int) $lapangan->harga_per_jam }}" data-maks="{{ $maksJam }}">
            <input type="hidden" name="lapangan" value="{{ $lapangan->id }}">
            <input type="hidden" name="tanggal" value="{{ $tanggal->toDateString() }}">

            <div class="mt-3 grid grid-cols-3 gap-2 md:grid-cols-6">
                @foreach ($slot as $s)
                    <label class="{{ $s['bisa'] ? 'cursor-pointer' : 'cursor-not-allowed' }}">
                        <input type="checkbox" name="jadwal[]" value="{{ $s['id'] }}"
                               class="slot peer sr-only" @disabled(! $s['bisa'])>
                        <span class="block rounded-xl border py-2.5 text-center text-sm font-semibold transition
                                     {{ $s['bisa']
                                        ? 'border-brand-200 bg-brand-50 text-brand-800 peer-checked:border-brand-700 peer-checked:bg-brand-700 peer-checked:text-white'
                                        : 'border-slate-200 bg-slate-100 text-slate-400' }}">
                            <span class="jam-label">{{ $s['label'] }}</span>
                            @if (! $s['bisa'])
                                <span class="block text-[10px] font-medium uppercase">{{ $s['alasan'] }}</span>
                            @endif
                        </span>
                    </label>
                @endforeach
            </div>

            <p class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-xs text-slate-500">
                <span><span class="mr-1 inline-block h-2.5 w-2.5 rounded bg-brand-100 align-middle"></span>Tersedia</span>
                <span><span class="mr-1 inline-block h-2.5 w-2.5 rounded bg-brand-700 align-middle"></span>Dipilih</span>
                <span><span class="mr-1 inline-block h-2.5 w-2.5 rounded bg-slate-200 align-middle"></span>Tidak tersedia</span>
            </p>

            <div class="fixed inset-x-0 bottom-[60px] z-30 border-t border-slate-200 bg-white px-5 py-3 md:static md:mt-6 md:rounded-2xl md:border md:shadow-sm">
                <div class="mx-auto flex max-w-3xl items-center justify-between gap-4">
                    <div>
                        <p class="text-xs text-slate-500" id="ringkas-jam">Belum ada jam dipilih</p>
                        <p class="text-xl font-extrabold text-brand-900" id="ringkas-harga">Rp0</p>
                    </div>
                    <button type="submit" id="btn-lanjut" disabled
                            class="rounded-full bg-brand-700 px-6 py-3 font-semibold text-white transition hover:bg-brand-800 disabled:cursor-not-allowed disabled:bg-slate-300">
                        Lanjut
                    </button>
                </div>
            </div>
        </form>
    @endif

    @endif
</div>

<script>
(function () {
    const form = document.getElementById('form-slot');
    if (!form) return;

    const boxes = Array.from(form.querySelectorAll('.slot'));
    const harga = parseInt(form.dataset.harga, 10);
    const maks  = parseInt(form.dataset.maks, 10);
    const ringJam   = document.getElementById('ringkas-jam');
    const ringHarga = document.getElementById('ringkas-harga');
    const btn       = document.getElementById('btn-lanjut');

    const dipilih = () => boxes.map((b, i) => b.checked ? i : -1).filter(i => i >= 0);
    const valid = (idx) => idx.length <= maks && idx.every((v, k) => k === 0 || v === idx[k - 1] + 1);
    const rupiah = (n) => 'Rp' + n.toLocaleString('id-ID');
    const jam = (i) => boxes[i].parentElement.querySelector('.jam-label').textContent.trim();

    function segarkan() {
        const idx = dipilih();
        if (idx.length === 0) {
            ringJam.textContent = 'Belum ada jam dipilih';
            ringHarga.textContent = 'Rp0';
            btn.disabled = true;
            return;
        }
        const akhir = parseInt(jam(idx[idx.length - 1]), 10) + 1;
        ringJam.textContent = idx.length + ' jam · ' + jam(idx[0]) + ' - ' + String(akhir).padStart(2, '0') + ':00';
        ringHarga.textContent = rupiah(idx.length * harga);
        btn.disabled = false;
    }

    boxes.forEach((box) => {
        box.addEventListener('change', () => {
            if (!valid(dipilih())) {
                const barusan = box.checked;
                boxes.forEach(b => b.checked = false);
                box.checked = barusan;
            }
            segarkan();
        });
    });

    segarkan();
})();
</script>
@endsection
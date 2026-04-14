@extends('layout.index')
@section('content')
@section('title', 'Riwayat Denda Buku')
@section('page_title', 'Riwayat Denda Buku')

<div class="mb-6">
    <h2 class="text-2xl font-semibold text-gray-800">Daftar denda - lunas</h2>
    <p class="text-sm text-gray-500">Konfirmasi pengembalian dan kelola denda keterlambatan/kerusakan.</p>
</div>
<div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
    <table class="w-full text-left border-collapse">
        <thead>
            <tr class="bg-gray-50/50 text-slate-400 text-[11px] uppercase tracking-[0.1em] border-b border-gray-100">
                <th class="px-6 py-5 font-bold">Buku</th>
                <th class="px-6 py-5 font-bold">Peminjam</th>
                <th class="px-6 py-5 font-bold">Jatuh Tempo</th>
                <th class="px-6 py-5 font-bold text-center">Status</th>
                <th class="px-6 py-5 font-bold text-center">Total Tunggakan</th>
                <th class="px-6 py-5 font-bold text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50 text-[13px]">
            @forelse ($denda_dibayar as $kembali)
                <tr class="hover:bg-blue-50/30 transition-colors group">
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span
                                class="font-bold text-slate-700 uppercase tracking-tight">{{ $kembali->peminjaman->buku->kode_buku ?? 'N/A' }}</span>
                            <span
                                class="text-[11px] text-slate-400 truncate max-w-[150px]">{{ $kembali->peminjaman->buku->judul_buku }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span
                                class="font-semibold text-slate-700">{{ $kembali->peminjaman->anggota->nama_lengkap ?? 'N/A' }}</span>
                            <span
                                class="text-[11px] text-slate-400">{{ $kembali->peminjaman->anggota->nomer_induk ?? 'N/A' }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <div
                            class="inline-flex items-center text-slate-600 bg-gray-100 px-2 py-1 rounded-md text-[12px]">
                            <i class="ph ph-calendar-blank mr-1.5"></i>
                            {{ \Carbon\Carbon::parse($kembali->peminjaman->tanggal_pengembalian)->format('d M Y') }}
                        </div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span
                            class="bg-emerald-100 text-emerald-600 py-1 px-3 rounded-full font-bold text-[10px] uppercase tracking-wider">
                            Lunas
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        {{ $kembali->nominal }}
                    </td>
                    <td class="px-6 py-4 text-center">
                        @php
                            $tglPinjamRaw = \Carbon\Carbon::parse($kembali->peminjaman->tanggal_pinjam);
                            $tglTempoRaw = \Carbon\Carbon::parse($kembali->peminjaman->tanggal_pengembalian);
                            $tglKembaliRaw = $kembali->tanggal_kembalikan
                                ? \Carbon\Carbon::parse($kembali->tanggal_kembalikan)
                                : null;
                            $sisa = $kembali->nominal - $kembali->jumlah_bayar;
                            $kembalian = $kembali->jumlah_bayar - $kembali->nominal;

                            $dataDetail = [
                                'id' => $kembali->id,
                                'nis' => $kembali->peminjaman->anggota->nomer_induk,
                                'nama' => $kembali->peminjaman->anggota->nama_lengkap,
                                'jk' => $kembali->peminjaman->anggota->jenis_kelamin,
                                'alamat' => $kembali->peminjaman->anggota->alamat,
                                'tgl_pinjam' => $tglPinjamRaw->format('d F Y'),
                                'tgl_tempo' => $tglTempoRaw->format('d F Y'),
                                'tgl_dikembalikan' => $tglKembaliRaw ? $tglKembaliRaw->format('d F Y') : '-',
                                'terlambat' =>
                                    $tglKembaliRaw && $tglKembaliRaw->gt($tglTempoRaw)
                                        ? $tglKembaliRaw->diffInDays($tglTempoRaw)
                                        : 0,
                                'kode_buku' => $kembali->peminjaman->buku->kode_buku,
                                'judul_buku' => $kembali->peminjaman->buku->judul_buku,
                                'penulis' => $kembali->peminjaman->buku->penulis,
                                'tahun_terbit' => $kembali->peminjaman->buku->tahun_terbit,
                                'sisa_denda' => $sisa > 0 ? $sisa : 0,
                                'kembalian' => $kembalian > 0 ? $kembalian : 0,
                                'jumlah_bayar' => $kembali->jumlah_bayar,
                                'total_denda' => $kembali->nominal,
                            ];
                        @endphp
                        <button onclick="openDetailModalSelesai({{ json_encode($dataDetail) }})"
                            class="bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white p-2 px-4 rounded-xl transition-all font-bold text-xs uppercase">
                            Detail
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-20 text-center">
                        <div class="flex flex-col items-center opacity-40">
                            <i class="ph ph-folder-open text-6xl mb-2"></i>
                            <p class="text-sm font-semibold text-slate-500">Belum ada riwayat denda</p>
                        </div>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div id="modalDetail"
    class="fixed inset-0 z-[1000] hidden bg-slate-900/60 backdrop-blur-md flex items-center justify-center p-4">
    <div
        class="relative bg-white rounded-[2rem] shadow-2xl w-full max-w-4xl max-h-[90vh] overflow-hidden transform transition-all duration-300 scale-95 opacity-0 flex flex-col">

        <div class="p-8 border-b flex justify-between items-center bg-gray-50/50">
            <div>
                <h2 class="text-xl text-slate-800 tracking-tight italic">DETAIL TRANSAKSI</h2>
                <p class="text-xs text-slate-400 font-medium uppercase tracking-widest">Informasi lengkap pengembalian &
                    denda</p>
            </div>
            <button onclick="closeDetailModalSelesai()"
                class="bg-white border p-2 px-4 rounded-xl hover:bg-red-50 hover:text-red-500 transition-colors font-bold text-xs uppercase">Tutup</button>
        </div>

        <div class="p-8 overflow-y-auto space-y-10 flex-1 custom-scrollbar">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <div class="space-y-8">
                    <section>
                        <h3 class="text-[10px] uppercase text-blue-500 tracking-[0.2em] mb-4">Profil Peminjam</h3>
                        <div class="bg-slate-50 rounded-2xl p-5 border border-slate-100 space-y-3">
                            <div class="flex justify-between border-b border-slate-200/50 pb-2">
                                <span class="text-xs text-slate-400 font-bold uppercase">Nama</span>
                                <span id="view_nama" class="text-sm font-bold text-slate-700 text-right"></span>
                            </div>
                            <div class="flex justify-between border-b border-slate-200/50 pb-2">
                                <span class="text-xs text-slate-400 font-bold uppercase">NIS/NIK</span>
                                <span id="view_nis" class="text-sm font-medium text-slate-600"></span>
                            </div>
                            <div class="flex flex-col">
                                <span class="text-xs text-slate-400 font-bold uppercase mb-1">Alamat</span>
                                <span id="view_alamat" class="text-xs text-slate-500 leading-relaxed italic"></span>
                            </div>
                        </div>
                    </section>

                    <section>
                        <h3 class="text-[10px] uppercase text-amber-500 tracking-[0.2em] mb-4">Informasi Buku</h3>
                        <div class="bg-amber-50/30 rounded-2xl p-5 border border-amber-100/50 space-y-3">
                            <div class="flex items-center gap-3">
                                <div class="bg-white p-3 rounded-xl border border-amber-200 text-amber-600 shadow-sm">
                                    <i class="ph-bold ph-book text-xl"></i>
                                </div>
                                <div>
                                    <p id="view_judul_buku" class="text-sm text-slate-800 leading-tight"></p>
                                    <p id="view_kode_buku"
                                        class="text-[11px] font-bold text-amber-600 uppercase tracking-tighter"></p>
                                </div>
                            </div>
                            <div class="pt-3 flex justify-between text-[11px] font-medium text-slate-400">
                                <span>Penulis: <b id="view_penulis" class="text-slate-600"></b></span>
                                <span id="view_tahun"></span>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="space-y-8">
                    <section>
                        <h3 class="text-[10px] uppercase text-purple-500 tracking-[0.2em] mb-4">Timeline Pengembalian
                        </h3>
                        <div class="grid grid-cols-2 gap-3 font-bold text-center">
                            <div class="bg-gray-50 rounded-2xl p-4 border border-gray-100">
                                <p class="text-[9px] text-slate-400 uppercase mb-1">Pinjam</p>
                                <p id="view_tgl_pinjam" class="text-xs text-slate-700"></p>
                            </div>
                            <div class="bg-red-50 rounded-2xl p-4 border border-red-100">
                                <p class="text-[9px] text-red-400 uppercase mb-1">Jatuh Tempo</p>
                                <p id="view_tgl_tempo" class="text-xs text-red-600"></p>
                            </div>
                            <div
                                class="bg-blue-50 rounded-2xl p-4 border border-blue-100 col-span-2 flex justify-between items-center">
                                <div class="text-left">
                                    <p class="text-[9px] text-blue-400 uppercase">Kembali Realitas</p>
                                    <p id="view_tgl_kembali" class="text-xs text-blue-700"></p>
                                </div>
                                <div class="bg-white px-3 py-1 rounded-full border border-blue-200">
                                    <span id="view_terlambat" class="text-[10px] text-blue-600"></span>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section>
                        <h3 class="text-[10px] uppercase text-emerald-500 tracking-[0.2em] mb-4">Ringkasan Keuangan</h3>
                        <div class="bg-slate-900 rounded-[1.5rem] p-6 shadow-xl text-white space-y-4">
                            <div class="flex justify-between items-center border-b border-white/10 pb-4">
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Total Tagihan</span>
                                <span id="view_total_denda" class="text-lg text-white"></span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] font-bold text-slate-400 uppercase">Dibayarkan</span>
                                <span id="view_bayar" class="text-sm font-bold text-emerald-400"></span>
                            </div>
                            <div class="flex justify-between items-center pt-2">
                                <span id="label_finance" class="text-[10px] font-bold uppercase">Status</span>
                                <span id="view_finance_result" class="text-sm"></span>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar {
        width: 6px;
    }

    .custom-scrollbar::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    .custom-scrollbar::-webkit-scrollbar-thumb {
        background: #e2e8f0;
        border-radius: 10px;
    }
</style>

<script>
    const modalDetail = document.getElementById('modalDetail');
    const modalContent = modalDetail.querySelector('.relative');

    function openDetailModalSelesai(data) {
        // Anggota
        document.getElementById('view_nis').innerText = data.nis;
        document.getElementById('view_nama').innerText = data.nama;
        document.getElementById('view_alamat').innerText = data.alamat;

        // Timeline
        document.getElementById('view_tgl_pinjam').innerText = data.tgl_pinjam;
        document.getElementById('view_tgl_tempo').innerText = data.tgl_tempo;
        document.getElementById('view_tgl_kembali').innerText = data.tgl_dikembalikan;
        document.getElementById('view_terlambat').innerText = data.terlambat + ' Hari Terlambat';

        // Buku
        document.getElementById('view_kode_buku').innerText = data.kode_buku;
        document.getElementById('view_judul_buku').innerText = data.judul_buku;
        document.getElementById('view_penulis').innerText = data.penulis;
        document.getElementById('view_tahun').innerText = data.tahun_terbit;

        // Finance
        document.getElementById('view_total_denda').innerText = formatRupiah(data.total_denda);
        document.getElementById('view_bayar').innerText = formatRupiah(data.jumlah_bayar);

        const labelFinance = document.getElementById('label_finance');
        const resFinance = document.getElementById('view_finance_result');

        if (data.sisa_denda > 0) {
            labelFinance.innerText = "SISA HUTANG";
            labelFinance.classList.add('text-red-400');
            resFinance.innerText = formatRupiah(data.sisa_denda);
            resFinance.classList.add('text-red-400');
            resFinance.classList.remove('text-emerald-400');
        } else {
            labelFinance.innerText = "UANG KEMBALI";
            labelFinance.classList.add('text-emerald-400');
            resFinance.innerText = formatRupiah(data.kembalian);
            resFinance.classList.add('text-emerald-400');
            resFinance.classList.remove('text-red-400');
        }

        modalDetail.classList.remove('hidden');
        modalDetail.classList.add('flex');
        document.body.style.overflow = 'hidden';

        setTimeout(() => {
            modalContent.classList.remove('scale-95', 'opacity-0');
            modalContent.classList.add('scale-100', 'opacity-100');
        }, 50);
    }

    function closeDetailModalSelesai() {
        modalContent.classList.remove('scale-100', 'opacity-100');
        modalContent.classList.add('scale-95', 'opacity-0');

        setTimeout(() => {
            modalDetail.classList.replace('flex', 'hidden');
            document.body.style.overflow = 'auto';
        }, 300);
    }

    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(number);
    }

    modalDetail.addEventListener('click', (e) => {
        if (e.target === modalDetail) closeDetailModalSelesai();
    });
</script>
@endsection

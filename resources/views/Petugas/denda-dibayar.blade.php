               <div>
                   <div class="mb-6">
                       <h2 class="text-2xl font-semibold text-gray-800">Daftar denda - lunas</h2>
                       <p class="text-sm text-gray-500">Konfirmasi pengembalian dan kelola denda keterlambatan/kerusakan.
                       </p>
                   </div>
                   <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                       <table class="w-full text-left">
                           <thead>
                               <tr class="bg-gray-50 text-gray-400 text-[12px] uppercase tracking-wider border-b">
                                   <th class="px-6 py-4 font-medium">Kode Buku</th>
                                   <th class="px-6 py-4 font-medium">NIK/NIS</th>
                                   <th class="px-6 py-4 font-medium">Nama</th>
                                   <th class="px-6 py-4 font-medium">Jatuh Tempo</th>
                                   <th class="px-6 py-4 font-medium text-center">Status</th>
                                   <th class="px-6 py-4 font-medium text-center">Aksi</th>
                               </tr>
                           </thead>
                           <tbody class="divide-y divide-gray-100 text-[13px]">
                               @forelse ($denda_dibayar  as $kembali)
                                   <tr>
                                       <td class="px-6 py-4 font-medium">
                                           {{ $kembali->peminjaman->buku->kode_buku ?? 'N/A' }}</td>
                                       <td class="px-6 py-4">{{ $kembali->peminjaman->anggota->nomer_induk ?? 'N/A' }}
                                       </td>
                                       <td class="px-6 py-4 font-medium">
                                           {{ $kembali->peminjaman->anggota->nama_lengkap ?? 'N/A' }}
                                       </td>
                                       <td class="px-6 py-4">
                                           {{ \Carbon\Carbon::parse($kembali->peminjaman->tanggal_pengembalian)->format('d/m/Y') }}
                                       </td>
                                       <td class="px-6 py-4 text-center">
                                           <span
                                               class="bg-purple-100 font-bold text-green-600 py-1.5 px-2 rounded-full font-bold text-[10px] uppercase tracking-wider shadow-sm">
                                               Selesai
                                           </span>
                                       </td>
                                       <td class="px-6 py-4 text-center">
                                           @php
                                               // Gunakan parse() biar string dipaksa jadi object Carbon
                                               $tglPinjamRaw = \Carbon\Carbon::parse(
                                                   $kembali->peminjaman->tanggal_pinjam,
                                               );
                                               $tglTempoRaw = \Carbon\Carbon::parse(
                                                   $kembali->peminjaman->tanggal_pengembalian,
                                               );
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
                                                   'tgl_pinjam' => $tglPinjamRaw->format('Y-m-d'),
                                                   'tgl_tempo' => $tglTempoRaw->format('Y-m-d'),
                                                   'tgl_dikembalikan' => $tglKembaliRaw
                                                       ? $tglKembaliRaw->format('Y-m-d')
                                                       : '-',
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
                                               class="text-blue-600 hover:text-blue-800 transition transform active:scale-90 inline-block">
                                               Detail
                                           </button>
                                       </td>
                                   </tr>
                               @empty
                                   <tr>
                                       <td colspan="6" class="px-6 py-12 text-center">
                                           <div class="flex flex-col items-center justify-center text-gray-400">
                                               <svg class="w-12 h-12 mb-3 opacity-20" fill="none"
                                                   stroke="currentColor" viewBox="0 0 24 24">
                                                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                       d="box-archive" />
                                               </svg>
                                               <p class="text-base font-medium">Belum ada data denda</p>
                                               <p class="text-[12px]">Semua tagihan denda telah diselesaikan atau tidak
                                                   ditemukan.
                                               </p>
                                           </div>
                                       </td>
                                   </tr>
                               @endforelse
                           </tbody>
                       </table>

                   </div>
               </div>

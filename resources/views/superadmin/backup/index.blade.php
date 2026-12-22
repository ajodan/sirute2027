<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 w-full">
            <div>
                <h2 class="font-bold text-xl text-[#4B465C] leading-tight">
                    {{ __('Backup Database Keseluruhan') }}
                </h2>
                <p class="text-xs text-slate-400 mt-1">
                    Cadangkan seluruh struktur tabel, data warga, transaksi kas, dan pengaturan sistem ke file SQL.
                </p>
            </div>
            <form action="{{ route('superadmin.backup.store') }}" method="POST"
                  x-data="{ loading: false }" @submit="loading = true">
                @csrf
                <button type="submit" :disabled="loading"
                        class="inline-flex items-center gap-2 bg-[#7367F0] hover:bg-[#675DD8] disabled:opacity-60 text-white font-semibold py-2.5 px-5 rounded-xl text-xs shadow-md shadow-[#7367F0]/25 transition-all">
                    <i class="fa-solid fa-database" x-show="!loading"></i>
                    <i class="fa-solid fa-spinner fa-spin" x-show="loading" style="display: none;"></i>
                    <span x-text="loading ? 'Sedang Membackup...' : '+ Buat Backup Baru'">+ Buat Backup Baru</span>
                </button>
            </form>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Ringkasan Database -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl p-5 border border-slate-200/70 shadow-vuexy-sm flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-[#7367F0]/10 text-[#7367F0] flex items-center justify-center text-lg shrink-0">
                    <i class="fa-solid fa-server"></i>
                </div>
                <div>
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Database Aktif</span>
                    <h3 class="text-base font-bold text-[#4B465C]">{{ $dbName }}</h3>
                </div>
            </div>

            <div class="bg-white rounded-xl p-5 border border-slate-200/70 shadow-vuexy-sm flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-[#28C76F]/10 text-[#28C76F] flex items-center justify-center text-lg shrink-0">
                    <i class="fa-solid fa-table"></i>
                </div>
                <div>
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Total Tabel</span>
                    <h3 class="text-base font-bold text-[#4B465C]">{{ $tableCount }} Tabel</h3>
                </div>
            </div>

            <div class="bg-white rounded-xl p-5 border border-slate-200/70 shadow-vuexy-sm flex items-center gap-4">
                <div class="w-11 h-11 rounded-xl bg-[#00CFDD]/10 text-[#00CFDD] flex items-center justify-center text-lg shrink-0">
                    <i class="fa-solid fa-box-archive"></i>
                </div>
                <div>
                    <span class="text-[11px] font-semibold uppercase tracking-wider text-slate-400">Arsip Backup</span>
                    <h3 class="text-base font-bold text-[#4B465C]">{{ $backups->count() }} File</h3>
                </div>
            </div>
        </div>

        <!-- Daftar File Backup -->
        <div class="bg-white rounded-xl border border-slate-200/70 shadow-vuexy-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-bold text-[#4B465C]">Riwayat Backup Database</h3>
                <span class="text-[11px] text-slate-400">Format: Full SQL Dump</span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-[#F8F7FA]">
                        <tr>
                            <th class="px-6 py-3.5 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Nama File</th>
                            <th class="px-6 py-3.5 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Ukuran</th>
                            <th class="px-6 py-3.5 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Status File</th>
                            <th class="px-6 py-3.5 text-left text-[11px] font-bold text-slate-500 uppercase tracking-wider">Waktu Backup</th>
                            <th class="px-6 py-3.5 text-right text-[11px] font-bold text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-100">
                        @forelse($backups as $backup)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-[#4B465C]">
                                    <div class="flex items-center gap-2.5">
                                        <i class="fa-solid fa-file-code text-[#7367F0]"></i>
                                        <span>{{ $backup->file_name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs font-medium text-slate-600 tabular-nums">
                                    @if($backup->resolved_size >= 1048576)
                                        {{ number_format($backup->resolved_size / 1048576, 2) }} MB
                                    @else
                                        {{ number_format($backup->resolved_size / 1024, 2) }} KB
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs">
                                    @if($backup->file_exists)
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#28C76F]/10 text-[#28C76F]">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-[#EA5455]/10 text-[#EA5455]">
                                            File Hilang
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-xs text-slate-500">
                                    {{ $backup->created_at->format('d M Y H:i:s') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-xs font-semibold">
                                    @if($backup->file_exists)
                                        <a href="{{ route('superadmin.backup.download', $backup->id) }}"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#7367F0]/10 text-[#7367F0] hover:bg-[#7367F0] hover:text-white transition-colors mr-2">
                                            <i class="fa-solid fa-download"></i>
                                            <span>Download</span>
                                        </a>
                                    @endif
                                    <form action="{{ route('superadmin.backup.destroy', $backup->id) }}" method="POST" class="inline-block">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                onclick="return confirm('Hapus file backup ini?')"
                                                class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#EA5455]/10 text-[#EA5455] hover:bg-[#EA5455] hover:text-white transition-colors">
                                            <i class="fa-solid fa-trash-can"></i>
                                            <span>Hapus</span>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-sm text-center text-slate-400">
                                    <i class="fa-solid fa-database text-2xl text-slate-300 mb-2 block"></i>
                                    Belum ada backup database. Klik tombol <strong>+ Buat Backup Baru</strong> untuk mencadangkan database.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>

<x-app-layout>
    <div class="mb-6 flex flex-col md:flex-row md:justify-between md:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Aspirasi & Laporan Warga</h2>
            <p class="text-gray-600">Sampaikan keluhan, aspirasi, saran, atau laporan terkait lingkungan RT secara langsung.</p>
        </div>
        <button onclick="document.getElementById('modal-aspiration').classList.remove('hidden')" class="px-4 py-2 bg-indigo-600 text-white rounded-lg shadow hover:bg-indigo-700 transition">
            + Kirim Aspirasi Baru
        </button>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-3 bg-emerald-100 text-emerald-700 rounded-lg">{{ session('success') }}</div>
    @endif

    <div class="space-y-6">
        @foreach($aspirasis as $item)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <div class="flex justify-between items-start gap-4 mb-3">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">{{ $item->judul }}</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Dikirim pada: {{ $item->created_at->format('d M Y H:i') }}</p>
                </div>
                <span class="px-2.5 py-1 text-xs font-semibold rounded-full uppercase
                    {{ $item->status == 'selesai' ? 'bg-green-100 text-green-800' : ($item->status == 'ditanggapi' ? 'bg-indigo-100 text-indigo-800' : 'bg-amber-100 text-amber-800') }}">
                    {{ $item->status }}
                </span>
            </div>
            
            <div class="bg-gray-50 rounded-lg p-4 text-sm text-gray-700 mb-4 whitespace-pre-line">
                {{ $item->isi }}
            </div>

            @if($item->tanggapan)
            <div class="bg-indigo-50 border border-indigo-100 rounded-lg p-4 text-sm">
                <p class="font-bold text-indigo-800 mb-1">Tanggapan Ketua RT:</p>
                <p class="text-gray-700 whitespace-pre-line">{{ $item->tanggapan }}</p>
            </div>
            @else
            <p class="text-xs text-gray-500 italic">Belum ditanggapi oleh Ketua RT.</p>
            @endif
        </div>
        @endforeach

        @if($aspirasis->isEmpty())
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 text-center text-gray-500">Belum ada aspirasi atau laporan yang dikirim.</div>
        @endif

        <div>
            {{ $aspirasis->links() }}
        </div>
    </div>

    <!-- Modal Aspiration -->
    <div id="modal-aspiration" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-lg shadow-lg rounded-xl bg-white">
            <h3 class="text-lg font-bold text-gray-900 mb-4">Kirim Aspirasi / Laporan</h3>
            <form action="{{ route('warga.aspirasi.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul / Topik</label>
                    <input type="text" name="judul" required placeholder="Contoh: Lampu Jalan Mati, Kerja Bakti, dll." class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Detail Laporan / Aspirasi</label>
                    <textarea name="isi" rows="6" required placeholder="Tuliskan secara detail saran, keluhan, atau aspirasi Anda..." class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('modal-aspiration').classList.add('hidden')" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">Kirim Aspirasi</button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>

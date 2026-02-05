@extends('layouts.app')

@section('title', 'Portal Arsip Operasional')

@section('content')
<div class="pt-36 pb-20 px-6 bg-gray-50 min-h-screen">
    <div class="max-w-7xl mx-auto space-y-12">
        
        <div class="fade-in space-y-6">
            <div>
                <h2 class="text-3xl font-bold text-gray-900">Portal <span class="gradient-text">Input</span></h2>
                <p class="text-sm text-gray-500 mt-2">Registrasi materi baru ke database operasional.</p>
            </div>

            <div class="bg-white rounded-[2rem] shadow-xl border border-gray-100 p-8">
                <form id="archiveForm" class="space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="space-y-4">
                            <div>
                                <label class="text-xs font-bold text-gray-400 tracking-widest uppercase">Tanggal</label>
                                <input type="date" name="tanggal" class="w-full bg-gray-50 border-none rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 transition-all mt-1">
                            </div>
                            <div>
                                <label class="text-xs font-bold text-gray-400 tracking-widest uppercase">Materi / Judul</label>
                                <input type="text" name="judul" placeholder="Judul episode..." class="w-full bg-gray-50 border-none rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 transition-all mt-1">
                            </div>
                        </div>
                        <div class="space-y-4">
                            <div>
                                <label class="text-xs font-bold text-gray-400 tracking-widest uppercase">Kategori</label>
                                <select name="jenis_arsip" class="w-full bg-gray-50 border-none rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 transition-all mt-1">
                                    <option value="berita">Berita</option>
                                    <option value="program">Program</option>
                                    <option value="kmb">KMB</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-xs font-bold text-gray-400 tracking-widest uppercase">Link Drive</label>
                                <input type="url" name="link_aset" placeholder="https://..." class="w-full bg-gray-50 border-none rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 transition-all mt-1">
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" id="btnSimpan" class="w-full bg-blue-600 text-white font-bold py-4 rounded-xl shadow-lg hover:bg-blue-700 transition-all">
                        Simpan ke Database
                    </button>
                </form>
            </div>
        </div>

        <hr class="border-gray-200">

        <div class="space-y-6 fade-in">
            <div class="flex justify-between items-center">
                <h3 class="text-2xl font-bold text-gray-800">Arsip Terbaru</h3>
                <div class="flex gap-2">
                    <span class="px-4 py-2 bg-blue-100 text-blue-700 rounded-full text-xs font-bold">Semua Data</span>
                </div>
            </div>

            <div class="bg-white rounded-[2rem] shadow-xl overflow-hidden border border-gray-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-gray-50/50">
                            <tr>
                                <th class="p-6 text-xs font-bold text-gray-400 uppercase tracking-widest">Materi</th>
                                <th class="p-6 text-xs font-bold text-gray-400 uppercase tracking-widest">Kategori</th>
                                <th class="p-6 text-xs font-bold text-gray-400 uppercase tracking-widest">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach($latestArchives as $archive)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="p-6">
                                    <p class="font-bold text-gray-800">{{ $archive->judul }}</p>
                                    <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($archive->tanggal)->format('d M Y') }}</p>
                                </td>
                                <td class="p-6 text-sm text-gray-600 uppercase">{{ $archive->jenis_arsip }}</td>
                                <td class="p-6">
                                    <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-[10px] font-bold uppercase">
                                        {{ $archive->status }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>



<script>
document.getElementById('archiveForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    const btn = document.getElementById('btnSimpan');
    const formData = new FormData(e.target);
    btn.disabled = true;
    btn.innerText = 'Menyimpan...';

    try {
        const response = await fetch("{{ route('archive.store') }}", {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}' // Pastikan token CSRF disertakan
            }
        });

        const result = await response.json();

        if (result.success) {
            Swal.fire('Berhasil!', result.message, 'success').then(() => {
                location.reload(); 
            });
        } else {
            Swal.fire('Gagal!', result.message, 'error');
        }
    } catch (error) {
        Swal.fire('Error!', 'Terjadi kesalahan sistem.', 'error');
    } finally {
        btn.disabled = false;
        btn.innerText = 'Simpan ke Database';
    }
});
</script>
@endsection
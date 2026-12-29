@extends('layouts.app')

@section('title', 'Validasi Peserta & Rekapitulasi Rohaniwan')

@section('content')
<!-- Page Heading -->
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <a href="{{ route('admin.dashboard') }}" class="text-xs font-bold text-[#4e73df] hover:underline flex items-center gap-1 mb-1">
            <i class="fa-solid fa-arrow-left"></i> Kembali ke Dashboard
        </a>
        <h1 class="text-2xl font-black text-gray-800 tracking-tight">Validasi Candidates Peserta & Rekapitulasi Rohaniwan</h1>
        <p class="text-xs font-semibold text-gray-500">Verifikasi pakta tata tertib, pemetaan rohaniwan per agama, dan penunjukan perwakilan pesan & kesan wisudawan.</p>
    </div>
    
    <div class="flex items-center gap-2">
        <a href="{{ route('admin.candidates.export', request()->all()) }}" class="px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-lg shadow-sm flex items-center gap-2 transition-colors">
            <i class="fa-solid fa-file-excel"></i> Export Excel
        </a>
    </div>
</div>

<!-- Cleric Breakdown Summary Cards (FR-C2) -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5 mb-6">
    <h2 class="text-xs font-black text-[#4e73df] uppercase tracking-wider mb-3 flex items-center gap-2">
        <i class="fa-solid fa-hands-praying"></i> Hasil Rekapitulasi Jumlah Peserta Per Agama (Surat Tugas Resmi Rohaniwan)
    </h2>
    
    <div class="grid grid-cols-2 sm:grid-cols-6 gap-3">
        @foreach(['Islam', 'Protestan', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $rel)
            @php
                $rec = $clericRecap->firstWhere('religion', $rel);
                $totalRel = $rec ? $rec->total : 0;
            @endphp
            <div class="p-3 rounded bg-gray-50 border border-gray-200 text-center">
                <div class="text-xl font-black text-[#4e73df]">{{ $totalRel }}</div>
                <div class="text-[10px] font-bold text-gray-600 uppercase mt-0.5">{{ $rel }}</div>
            </div>
        @endforeach
    </div>

    <!-- Komposisi Berdasarkan Jenis Kelamin -->
    @php
        $totalMale = (int) ($genderRecap->firstWhere('gender', 'Laki-laki')->total ?? 0);
        $totalFemale = (int) ($genderRecap->firstWhere('gender', 'Perempuan')->total ?? 0);
        $totalUnspecified = (int) $genderRecap->filter(fn ($row) => ! in_array($row->gender, ['Laki-laki', 'Perempuan'], true))->sum('total');
        $totalGenderAll = $totalMale + $totalFemale + $totalUnspecified;
        $pctMale = $totalGenderAll > 0 ? round(($totalMale / $totalGenderAll) * 100) : 0;
        $pctFemale = $totalGenderAll > 0 ? round(($totalFemale / $totalGenderAll) * 100) : 0;
        $pctUnspecified = $totalGenderAll > 0 ? max(0, 100 - $pctMale - $pctFemale) : 0;
    @endphp
    <div class="mt-5 pt-4 border-t border-gray-100">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-3">
            <h2 class="text-xs font-black text-gray-700 uppercase tracking-wider flex items-center gap-2">
                <i class="fa-solid fa-venus-mars text-[#4e73df]"></i> Komposisi Berdasarkan Jenis Kelamin
            </h2>
            <span class="text-[11px] font-semibold text-gray-500">Total Peserta: <strong class="text-gray-800">{{ $totalGenderAll }}</strong></span>
        </div>

        <div class="grid grid-cols-1 {{ $totalUnspecified > 0 ? 'sm:grid-cols-3' : 'sm:grid-cols-2' }} gap-3 mb-3">
            <div class="p-3 rounded bg-blue-50/70 border border-blue-200 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 text-blue-600 flex items-center justify-center">
                        <i class="fa-solid fa-mars text-sm"></i>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-blue-700 uppercase">Laki-laki</div>
                        <div class="text-[11px] font-semibold text-gray-500">{{ $pctMale }}%</div>
                    </div>
                </div>
                <div class="text-xl font-black text-blue-700">{{ $totalMale }}</div>
            </div>

            <div class="p-3 rounded bg-pink-50/70 border border-pink-200 flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-pink-100 text-pink-600 flex items-center justify-center">
                        <i class="fa-solid fa-venus text-sm"></i>
                    </div>
                    <div>
                        <div class="text-[10px] font-bold text-pink-700 uppercase">Perempuan</div>
                        <div class="text-[11px] font-semibold text-gray-500">{{ $pctFemale }}%</div>
                    </div>
                </div>
                <div class="text-xl font-black text-pink-700">{{ $totalFemale }}</div>
            </div>

            @if($totalUnspecified > 0)
                <div class="p-3 rounded bg-gray-50 border border-gray-200 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-lg bg-gray-200 text-gray-600 flex items-center justify-center">
                            <i class="fa-solid fa-circle-question text-sm"></i>
                        </div>
                        <div>
                            <div class="text-[10px] font-bold text-gray-600 uppercase">Belum Diisi</div>
                            <div class="text-[11px] font-semibold text-gray-500">{{ $pctUnspecified }}%</div>
                        </div>
                    </div>
                    <div class="text-xl font-black text-gray-700">{{ $totalUnspecified }}</div>
                </div>
            @endif
        </div>

        <div class="w-full h-2.5 rounded-full overflow-hidden bg-gray-100 border border-gray-200 flex">
            @if($totalMale > 0)
                <div class="bg-blue-500 h-full transition-all" style="width: {{ ($totalMale / $totalGenderAll) * 100 }}%" title="Laki-laki: {{ $totalMale }} ({{ $pctMale }}%)"></div>
            @endif
            @if($totalFemale > 0)
                <div class="bg-pink-500 h-full transition-all" style="width: {{ ($totalFemale / $totalGenderAll) * 100 }}%" title="Perempuan: {{ $totalFemale }} ({{ $pctFemale }}%)"></div>
            @endif
            @if($totalUnspecified > 0)
                <div class="bg-gray-300 h-full transition-all" style="width: {{ ($totalUnspecified / $totalGenderAll) * 100 }}%" title="Belum Diisi: {{ $totalUnspecified }} ({{ $pctUnspecified }}%)"></div>
            @endif
        </div>
    </div>
</div>

<!-- Search & Filter Controls -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-4 mb-6">
    <form method="GET" action="{{ route('admin.candidates.index') }}" class="grid grid-cols-1 sm:grid-cols-5 gap-4">
        <div>
            <label class="block text-[10px] font-bold text-gray-600 uppercase mb-1">Pilih Periode Sumpah</label>
            <select name="period_id" onchange="this.form.submit()" class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded text-xs text-gray-900 font-semibold focus:outline-none focus:ring-2 focus:ring-[#4e73df]">
                @foreach($periods as $per)
                    <option value="{{ $per->id }}" {{ $selectedPeriodId == $per->id ? 'selected' : '' }}>
                        {{ $per->name }} ({{ $per->status }})
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-[10px] font-bold text-gray-600 uppercase mb-1">Filter Agama</label>
            <select name="religion" onchange="this.form.submit()" class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded text-xs text-gray-900 font-semibold focus:outline-none focus:ring-2 focus:ring-[#4e73df]">
                <option value="">-- Semua Agama --</option>
                @foreach(['Islam', 'Protestan', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $rel)
                    <option value="{{ $rel }}" {{ request('religion') == $rel ? 'selected' : '' }}>{{ $rel }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-[10px] font-bold text-gray-600 uppercase mb-1">Filter Jenis Kelamin</label>
            <select name="gender" onchange="this.form.submit()" class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded text-xs text-gray-900 font-semibold focus:outline-none focus:ring-2 focus:ring-[#4e73df]">
                <option value="">-- Semua Jenis Kelamin --</option>
                <option value="Laki-laki" {{ request('gender') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                <option value="Perempuan" {{ request('gender') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
            </select>
        </div>

        <div class="sm:col-span-2">
            <label class="block text-[10px] font-bold text-gray-600 uppercase mb-1">Cari Nama / NIM</label>
            <div class="flex gap-2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama kandidat atau NIM..." class="w-full px-3 py-2 bg-gray-50 border border-gray-300 rounded text-xs text-gray-900 focus:outline-none focus:ring-2 focus:ring-[#4e73df]">
                <button type="submit" class="px-4 py-2 bg-[#4e73df] hover:bg-[#2e59d9] text-white font-bold text-xs rounded shadow-sm">Cari</button>
            </div>
        </div>
    </form>
</div>

<!-- Candidates Table Card -->
<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
    <div class="px-6 py-3 bg-gray-50 border-b border-gray-200">
        <h6 class="text-xs font-black text-gray-700 uppercase tracking-wider m-0">Daftar Candidates Peserta</h6>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-gray-50 text-gray-700 uppercase font-bold border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3 w-20 text-center">No. Urut</th>
                    <th class="px-4 py-3">Nama & NIM</th>
                    <th class="px-4 py-3">Agama</th>
                    <th class="px-4 py-3">Jalur Masuk</th>
                    <th class="px-4 py-3">Pakta Tata Tertib</th>
                    <th class="px-4 py-3">Slide PPT</th>
                    <th class="px-4 py-3 text-center">Perwakilan Pesan-Kesan</th>
                    <th class="px-4 py-3 text-center">Koordinator Sumpah</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 text-gray-800">
                @forelse($candidates as $i => $c)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3 text-center w-20">
                            <div class="inline-flex items-center justify-center gap-1">
                                <div class="flex flex-col gap-0.5">
                                    @if(!$loop->first)
                                        <form action="{{ route('admin.candidates.move', $c->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="direction" value="up">
                                            <button type="submit" title="Naikkan Urutan (Ke Atas)" class="w-4 h-3 flex items-center justify-center bg-gray-100 hover:bg-[#4e73df] hover:text-white text-gray-500 rounded text-[7px] transition-colors">
                                                <i class="fa-solid fa-chevron-up"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="w-4 h-3 block"></span>
                                    @endif

                                    @if(!$loop->last)
                                        <form action="{{ route('admin.candidates.move', $c->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="direction" value="down">
                                            <button type="submit" title="Turunkan Urutan (Ke Bawah)" class="w-4 h-3 flex items-center justify-center bg-gray-100 hover:bg-[#4e73df] hover:text-white text-gray-500 rounded text-[7px] transition-colors">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="w-4 h-3 block"></span>
                                    @endif
                                </div>

                                <span class="w-6 h-6 rounded bg-blue-50 border border-blue-200 text-[#4e73df] font-black text-xs flex items-center justify-center">
                                    {{ $c->sort_order ?: ($candidates->firstItem() + $i) }}
                                </span>
                            </div>
                        </td>
                        <td class="px-4 py-3 font-bold text-gray-900">
                            <div>{{ $c->full_name }}</div>
                            <div class="text-[10px] text-[#4e73df] font-mono">NIM: {{ $c->nim }}</div>
                            @if($c->whatsapp_url)
                                <a href="{{ $c->whatsapp_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 mt-0.5 text-[10px] font-bold text-emerald-700 hover:text-emerald-800 hover:underline">
                                    <i class="fa-brands fa-whatsapp text-emerald-600"></i> {{ $c->whatsapp_number }}
                                </a>
                            @endif
                            @if($c->is_oath_coordinator)
                                <span class="inline-flex items-center gap-1 mt-0.5 px-1.5 py-0.5 bg-indigo-100 text-indigo-800 border border-indigo-200 rounded text-[9px] font-black">
                                    <i class="fa-solid fa-star text-[8px]"></i> Koordinator Sumpah
                                </span>
                            @endif
                            @if($c->is_speech_rep)
                                <span class="inline-flex items-center gap-1 mt-0.5 px-1.5 py-0.5 bg-amber-100 text-amber-800 border border-amber-200 rounded text-[9px] font-black">
                                    <i class="fa-solid fa-microphone text-[8px]"></i> Perwakilan Pesan & Kesan
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3 font-semibold text-gray-800">
                            <div>{{ $c->religion }}</div>
                            @if($c->gender)
                                <div class="text-[10px] text-gray-500 font-normal">{{ $c->gender }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-600">
                            <div>{{ $c->admission_path }}</div>
                            @if($c->admission_path_note)
                                <div class="text-[10px] text-gray-500 mt-0.5">{{ $c->admission_path_note }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($c->agreed_rules)
                                <span class="px-2 py-0.5 rounded text-[10px] font-black bg-emerald-100 text-emerald-800 border border-emerald-300">
                                    <i class="fa-solid fa-check"></i> Disetujui
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded text-[10px] font-black bg-red-100 text-red-800 border border-red-300">
                                    Belum
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if($c->ppt_file_path)
                                <a href="{{ asset('storage/' . $c->ppt_file_path) }}" target="_blank" class="text-[#4e73df] font-bold underline hover:text-[#2e59d9]">
                                    <i class="fa-solid fa-file-powerpoint"></i> PPT Terunggah
                                </a>
                            @else
                                <span class="text-gray-400 italic">Belum Ada</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($c->is_speech_rep)
                                <span class="px-3 py-1 bg-amber-100 text-amber-900 border border-amber-300 text-[10px] font-black rounded-full inline-flex items-center gap-1 shadow-sm">
                                    <i class="fa-solid fa-microphone"></i> Perwakilan Resmi (1 Orang)
                                </span>
                            @else
                                <form action="{{ route('admin.candidates.speech-rep', $c->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 bg-gray-100 hover:bg-[#4e73df] hover:text-white text-gray-700 text-[10px] font-bold rounded border border-gray-300 transition-colors">
                                        Tunjuk Perwakilan
                                    </button>
                                </form>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($c->is_oath_coordinator)
                                <span class="px-3 py-1 bg-indigo-100 text-indigo-900 border border-indigo-300 text-[10px] font-black rounded-full inline-flex items-center gap-1 shadow-sm">
                                    <i class="fa-solid fa-star"></i> Koordinator (1 Orang)
                                </span>
                            @else
                                <form action="{{ route('admin.candidates.oath-coordinator', $c->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-2.5 py-1 bg-gray-100 hover:bg-indigo-600 hover:text-white text-gray-700 text-[10px] font-bold rounded border border-gray-300 transition-colors">
                                        Tunjuk Koordinator
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-center text-gray-400">Tidak ada data kandidat ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 bg-gray-50 border-t border-gray-200">
        {{ $candidates->withQueryString()->links() }}
    </div>
</div>
@endsection

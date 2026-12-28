@extends('layouts.app')

@section('title', 'Naskah Lafal Sumpah Official - FKIK UNTAN')

@section('content')
<div class="print:m-0 print:p-0">

    <!-- Top Heading & Actions -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 print:hidden">
        <div>
            <a href="{{ route('public.index') }}" class="text-xs font-bold text-[#4e73df] hover:underline flex items-center gap-1 mb-1">
                <i class="fa-solid fa-arrow-left"></i> Kembali ke Portal Utama
            </a>
            <h1 class="text-2xl font-black text-gray-800 tracking-tight">Naskah Lafal Sumpah Official</h1>
            <p class="text-xs font-semibold text-gray-500">Naskah resmi pengucapan lafal sumpah profesi kesehatan Fakultas Kedokteran UNTAN.</p>
        </div>

        <div class="flex items-center gap-2">
            <a href="{{ route('public.index') }}" class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-lg transition-colors flex items-center gap-1.5">
                <i class="fa-solid fa-house text-xs"></i> Portal
            </a>
        </div>
    </div>

    @if(!$selectedProdi)
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-12 text-center">
            <i class="fa-solid fa-scroll text-4xl text-gray-300 mb-3 block"></i>
            <h3 class="text-base font-bold text-gray-800">Program Studi Tidak Ditemukan</h3>
        </div>
    @else
        <!-- Study Program Filter Tabs -->
        @if($studyPrograms->count() > 1)
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-4 mb-6 print:hidden">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <label class="text-xs font-bold text-gray-700 flex items-center gap-2">
                        <i class="fa-solid fa-graduation-cap text-[#4e73df]"></i> Pilih Program Studi:
                    </label>
                    <div class="flex flex-wrap gap-2">
                        @foreach($studyPrograms as $sp)
                            <a href="{{ route('public.oath-script', ['prodi_id' => $sp->id]) }}" class="px-3 py-1.5 rounded-lg text-xs font-bold transition-all {{ $selectedProdi->id === $sp->id ? 'bg-[#4e73df] text-white shadow-sm' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                                {{ $sp->name }} ({{ $sp->code }})
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        @if($selectedProdi->oath_pdf_path)
            {{-- PDF Viewer Full Width dari Admin --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden w-full">
                <div class="bg-blue-50 px-4 py-2.5 flex items-center justify-between border-b border-blue-200 print:hidden">
                    <span class="text-xs font-bold text-blue-800 flex items-center gap-1.5">
                        <i class="fa-solid fa-file-pdf text-red-500"></i> Dokumen Resmi Lafal Sumpah (PDF)
                    </span>
                    <div class="flex items-center gap-2">
                        <a href="{{ asset('storage/' . $selectedProdi->oath_pdf_path) }}" target="_blank" class="px-3 py-1 bg-white hover:bg-blue-100 text-[#4e73df] border border-blue-200 font-bold text-[10px] rounded flex items-center gap-1 transition-colors">
                            <i class="fa-solid fa-up-right-from-square"></i> Buka Penuh
                        </a>
                        <a href="{{ asset('storage/' . $selectedProdi->oath_pdf_path) }}" target="_blank" download class="px-3 py-1 bg-[#4e73df] hover:bg-[#2e59d9] text-white font-bold text-[10px] rounded flex items-center gap-1 transition-colors">
                            <i class="fa-solid fa-download"></i> Unduh File PDF
                        </a>
                    </div>
                </div>
                <iframe src="{{ asset('storage/' . $selectedProdi->oath_pdf_path) }}#zoom=100&navpanes=0" class="w-full block border-0" style="height: calc(100vh - 220px); min-height: 640px;" title="Naskah Lafal Sumpah PDF"></iframe>
            </div>
        @else
            <div class="bg-white rounded-xl shadow-sm border border-dashed border-gray-300 p-12 text-center w-full">
                <i class="fa-solid fa-file-pdf text-4xl text-gray-300 mb-3 block"></i>
                <p class="text-sm font-bold text-gray-700">Dokumen PDF Lafal Sumpah Belum Tersedia</p>
                <p class="text-xs text-gray-500 mt-1">File PDF resmi lafal sumpah untuk program studi {{ $selectedProdi->name }} belum diunggah oleh panitia admin prodi.</p>
            </div>
        @endif
    @endif

</div>
@endsection

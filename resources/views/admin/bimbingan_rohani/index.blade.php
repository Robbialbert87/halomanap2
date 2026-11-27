@extends('layouts.admin')

@section('title', 'Permohonan Bimbingan Rohani - Admin')

@push('styles')
<link rel="preconnect" href="https://cdn.datatables.net">
<link rel="stylesheet" href="https://cdn.datatables.net/3.0.1/css/dataTables.tailwindcss.min.css">
<style>
    .dt-container { color: #374151; }
    .dt-container input.dt-input,
    .dt-container select {
        background-color: #ffffff !important;
        color: #374151 !important;
    }
    .dt-container .dt-search .dt-input {
        font-size: 13px;
        line-height: 1.5;
        padding: 8px 12px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
        width: 260px;
        max-width: 100%;
        outline: none;
    }
    .dt-container .dt-search .dt-input::placeholder {
        color: #9ca3af;
        font-size: 13px;
    }
    .dt-container .dt-search .dt-input:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }
    .dt-container .dt-length select {
        font-size: 13px;
        padding: 6px 10px;
        border-radius: 8px;
        border: 1px solid #d1d5db;
    }
    .dt-container .dt-info {
        font-size: 12px;
        color: #6b7280;
    }
    #bimbingan-table thead th {
        background-color: #f9fafb !important;
        color: #374151 !important;
    }
    #bimbingan-table tbody tr {
        transition: background-color 0.15s ease-in-out;
    }
    #bimbingan-table tbody tr:hover,
    #bimbingan-table tbody tr:hover > td {
        background-color: #f3f4f6 !important;
    }
    #bimbingan-table th,
    #bimbingan-table td,
    .dt-container table thead th,
    .dt-container table tbody td {
        text-align: center !important;
    }
    #bimbingan-table .aksi-cell {
        min-width: 150px;
        justify-content: center;
    }
    .dt-container .dt-paging button {
        color: #374151 !important;
        background-color: #ffffff !important;
    }
    .dt-container .dt-paging button[aria-current="page"] {
        background-color: #ecfdf5 !important;
        color: #059669 !important;
        font-weight: 600;
    }
</style>
@endpush

@section('admin_content')
<div class="animate-fadeInUp">
    {{-- Mobile Header --}}
    <div class="md:hidden mb-3">
        <div class="flex items-center gap-2.5 p-1">
            <span class="w-9 h-9 rounded-2xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-sm shadow-emerald-200/50 flex-shrink-0">
                <i class="fa-solid fa-hands-praying text-white text-sm"></i>
            </span>
            <div>
                <p class="text-[9px] text-emerald-500 font-semibold tracking-wider uppercase font-heading">Bimbingan</p>
                <h1 class="text-base font-bold text-gray-800 font-heading">Rohani</h1>
            </div>
        </div>
    </div>

    {{-- Desktop Header --}}
    <div class="hidden md:flex flex-col md:flex-row md:items-center justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-800 font-heading">Permohonan Bimbingan Rohani</h1>
            <p class="text-sm text-gray-400 mt-1">Daftar permohonan layanan bimbingan rohani</p>
        </div>
        <div class="text-sm text-gray-400">
            Total: <span class="font-bold text-gray-700" id="total-count">{{ $permohonan->total() }}</span>
        </div>
    </div>

    {{-- Flash Message --}}
    @if(session('success'))
    <div class="bg-green-50 text-green-700 p-3 rounded-lg mb-4 border border-green-200 flex items-center gap-2">
        <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
    </div>
    @endif

    {{-- Filter --}}
    @php
        $fmtTanggal = function ($v) {
            if (!$v) return '';
            if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $v, $m)) return "{$m[3]}/{$m[2]}/{$m[1]}";
            if (preg_match('/^(\d{2})[\/\-](\d{2})[\/\-](\d{4})$/', $v)) return str_replace('-', '/', $v);
            return '';
        };
    @endphp
    <div class="mb-4 flex flex-wrap items-end gap-2 justify-between">
        <form id="filter-form" method="GET" class="flex flex-wrap items-end gap-2" onsubmit="return false;">
            <select name="status" id="filter-status" class="bg-white border border-gray-200 text-xs rounded-xl px-3 py-2 focus:ring-emerald-500 focus:border-emerald-500">
                <option value="">Semua Status</option>
                @foreach(['Pending', 'Diproses', 'Selesai', 'Dibatalkan'] as $s)
                <option value="{{ $s }}" {{ request('status') === $s ? 'selected' : '' }}>{{ $s === 'Pending' ? 'Menunggu' : $s }}</option>
                @endforeach
            </select>
            <div>
                <label class="block text-[10px] text-gray-400 mb-0.5">Dari Tanggal</label>
                <input type="text" name="date_from" id="filter-date-from" value="{{ $fmtTanggal(request('date_from')) }}" placeholder="dd/mm/yyyy"
                    inputmode="numeric" autocomplete="off"
                    class="bg-white border border-gray-200 text-xs rounded-xl px-3 py-2 w-28 focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <div>
                <label class="block text-[10px] text-gray-400 mb-0.5">Sampai Tanggal</label>
                <input type="text" name="date_to" id="filter-date-to" value="{{ $fmtTanggal(request('date_to')) }}" placeholder="dd/mm/yyyy"
                    inputmode="numeric" autocomplete="off"
                    class="bg-white border border-gray-200 text-xs rounded-xl px-3 py-2 w-28 focus:ring-emerald-500 focus:border-emerald-500">
            </div>
            <button type="button" id="filter-apply" class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs rounded-xl px-3 py-2 hover:bg-emerald-100">Filter</button>
            @if(request()->filled('status') || request()->filled('date_from') || request()->filled('date_to'))
            <a href="{{ route('admin.bimbingan-rohani.index') }}" id="filter-reset" class="bg-white border border-gray-200 text-xs rounded-xl px-3 py-2 text-gray-500 hover:text-gray-700">Reset</a>
            @else
            <a href="{{ route('admin.bimbingan-rohani.index') }}" id="filter-reset" class="bg-white border border-gray-200 text-xs rounded-xl px-3 py-2 text-gray-500 hover:text-gray-700 hidden">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.bimbingan-rohani.pdf', request()->query()) }}" id="pdf-link"
            class="inline-flex items-center gap-2 bg-gradient-to-br from-emerald-500 to-emerald-700 hover:from-emerald-600 hover:to-emerald-800 text-white text-xs font-semibold rounded-xl px-4 py-2 shadow-sm">
            <i class="fa-solid fa-file-pdf"></i> Download PDF
        </a>
    </div>

    {{-- Mobile List --}}
    <div class="md:hidden space-y-2.5 mb-4">
        @forelse($permohonan as $p)
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden active:scale-[0.99] transition-transform">
            <div class="flex items-start gap-3 px-3.5 py-3">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-emerald-400 to-emerald-600 flex items-center justify-center shadow-sm shadow-emerald-200/50 flex-shrink-0 text-white text-sm">
                    <i class="fa-solid fa-hands-praying"></i>
                </span>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-sm font-semibold text-gray-800 truncate">{{ $p->kode_permohonan }}</span>
                        <span class="text-[10px] text-gray-400 whitespace-nowrap">{{ $p->created_at->format('d M Y') }}</span>
                    </div>
                    <p class="text-xs text-gray-600 truncate">{{ $p->nama_pasien }}</p>
                    <div class="flex flex-wrap items-center gap-2 mt-1.5">
                        <span class="text-[10px] inline-flex px-2 py-0.5 rounded-full {{ $p->status_badge['class'] }}">{{ $p->status_badge['label'] }}</span>
                        <span class="text-[10px] text-gray-400">{{ $p->agama }} • {{ $p->unit->nama ?? '-' }}@if($p->room) ({{ $p->room->name }})@endif</span>
                    </div>
                    @if($p->jadwal_kunjungan)
                    <p class="text-[10px] text-gray-500 mt-1">Jadwal: {{ $p->jadwal_kunjungan->isoFormat('DD/MM/YYYY HH:mm') }} WIB</p>
                    @endif
                    <div class="flex gap-2 mt-2.5 flex-wrap">
                        <a href="{{ route('admin.bimbingan-rohani.show', $p) }}" class="text-[10px] px-2 py-1 bg-blue-50 text-blue-600 rounded-lg">Detail</a>
                        <form method="POST" action="{{ route('admin.bimbingan-rohani.destroy', $p) }}" onsubmit="return confirm('Hapus permohonan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-[10px] px-2 py-1 bg-red-50 text-red-600 rounded-lg">Hapus</button>
                        </form>
                        <form method="POST" action="{{ route('admin.bimbingan-rohani.jadwal', $p) }}" class="flex items-center gap-1.5">
                            @csrf
                            <input type="date" name="jadwal_kunjungan" value="{{ optional($p->jadwal_kunjungan)->format('Y-m-d') }}" class="text-[10px] bg-white border border-gray-200 rounded-lg px-2 py-1">
                            <button type="submit" class="text-[10px] px-2 py-1 bg-emerald-50 text-emerald-600 rounded-lg">Simpan</button>
                        </form>
                        <form method="POST" action="{{ route('admin.bimbingan-rohani.destroy', $p) }}" onsubmit="return confirm('Hapus permohonan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-[10px] px-2 py-1 bg-red-50 text-red-600 rounded-lg">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="text-center py-12 text-gray-400">
            <i class="fa-solid fa-hands-praying text-3xl mb-2 block"></i>
            <span class="text-sm">Belum ada permohonan</span>
        </div>
        @endforelse
        @if($permohonan->hasPages())
        <div class="pt-2">
            {{ $permohonan->links() }}
        </div>
        @endif
    </div>

    {{-- Desktop Table --}}
    <div class="hidden md:block bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto p-4">
            <table id="bimbingan-table" class="w-full text-center text-sm text-gray-600">
                <thead class="bg-gray-50 text-gray-700 font-semibold border-b border-gray-100 uppercase text-xs">
                    <tr>
                        <th class="px-4 py-4">Kode</th>
                        <th class="px-4 py-4">Pasien</th>
                        <th class="px-4 py-4">Agama</th>
                        <th class="px-4 py-4">Ruangan</th>
                        <th class="px-4 py-4">Asal Rohaniawan</th>
                        <th class="px-4 py-4">Jadwal Kunjungan</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-4 py-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.datatables.net/3.0.1/js/dataTables.min.js"></script>
<script src="https://cdn.datatables.net/3.0.1/js/dataTables.tailwindcss.min.js"></script>
<script>
(function () {
    const CSRF = '{{ csrf_token() }}';
    const DATA_URL = '{{ route('admin.bimbingan-rohani.data-table') }}';
    const STATUS_URL = (id) => '/admin/bimbingan-rohani/' + id + '/status';
    const VERIFY_URL = (id) => '/admin/bimbingan-rohani/' + id + '/verify';
    const REJECT_URL = (id) => '/admin/bimbingan-rohani/' + id + '/reject';
    const SHOW_URL = (id) => '/admin/bimbingan-rohani/' + id;
    const DESTROY_URL = (id) => '/admin/bimbingan-rohani/' + id;

    function esc(str) {
        return String(str ?? '').replace(/[&<>"']/g, function (m) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m];
        });
    }

    const table = new DataTable('#bimbingan-table', {
        serverSide: true,
        processing: true,
        ajax: {
            url: DATA_URL,
            data: function (d) {
                d.status = document.getElementById('filter-status')?.value || '';
                d.date_from = document.getElementById('filter-date-from')?.value || '';
                d.date_to = document.getElementById('filter-date-to')?.value || '';
            }
        },
        autoWidth: false,
        columnDefs: [
            { targets: 0, width: '90px' },
            { targets: 1, width: '150px' },
            { targets: 2, width: '70px' },
            { targets: 3, width: '140px' },
            { targets: 4, width: '120px' },
            { targets: 5, width: '110px' },
            { targets: 6, width: '90px' },
            { targets: 7, width: '130px' },
        ],
        order: [[7, 'desc']],
        pageLength: 10,
        lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, 'Semua']],
        columns: [
            {
                data: 'kode_permohonan',
                render: function (data, type, row) {
                    return '<span class="font-mono text-[11px] text-gray-600">' + esc(data) + '</span>';
                }
            },
            {
                data: 'nama_pasien',
                render: function (data, type, row) {
                    return '<div class="font-medium text-gray-700 text-xs">' + esc(row.nama_pasien) + '</div>' +
                           '<div class="text-[11px] text-gray-400">' + esc(row.no_hp) + '</div>';
                }
            },
            {
                data: 'agama',
                render: function (data, type, row) {
                    return '<span class="text-xs text-gray-600">' + esc(data) + '</span>';
                }
            },
            {
                data: 'unit_nama',
                render: function (data, type, row) {
                    return '<span class="text-xs text-gray-600">' + esc(row.unit_nama) + (row.room_name ? ' <span class="text-[11px] text-gray-400">(' + esc(row.room_name) + ')</span>' : '') + '</span>';
                }
            },
            {
                data: 'asal_rohaniawan',
                render: function (data, type, row) {
                    return '<span class="text-xs text-gray-600">' + esc(data) + '</span>';
                }
            },
            {
                data: 'jadwal_label',
                render: function (data, type, row) {
                    if (!row.jadwal_label) return '<span class="text-gray-400 text-xs">-</span>';
                    return '<span class="text-[11px] text-gray-600">' + esc(row.jadwal_label) + '</span>';
                }
            },
            {
                data: 'status',
                render: function (data, type, row) {
                    return '<span class="text-[10px] inline-flex px-2.5 py-1 rounded-full ' + esc(row.status_class) + '">' + esc(row.status_label) + '</span>';
                }
            },
            {
                data: 'id',
                orderable: false,
                searchable: false,
                render: function (data, type, row) {
                    const opts = ['Pending','Diproses','Selesai','Dibatalkan'].map(function (s) {
                        const label = s === 'Pending' ? 'Menunggu' : s;
                        return '<option value="' + s + '"' + (row.status === s ? ' selected' : '') + '>' + label + '</option>';
                    }).join('');
                    const statusForm =
                        '<form method="POST" action="' + STATUS_URL(row.id) + '" class="inline-block">' +
                            '<input type="hidden" name="_token" value="' + CSRF + '">' +
                            '<select name="status" onchange="if(confirm(\'Ubah status permohonan?\')) this.form.submit()" class="text-[11px] bg-white border border-gray-200 rounded-lg px-2 py-1 focus:ring-emerald-500 focus:border-emerald-500">' + opts + '</select>' +
                        '</form>';
                    const detailLink =
                        '<a href="' + SHOW_URL(row.id) + '" class="text-[11px] px-2.5 py-1 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 whitespace-nowrap">Detail</a>';
                    const deleteForm =
                        '<form method="POST" action="' + DESTROY_URL(row.id) + '" onsubmit="return confirm(\'Hapus permohonan ini?\')" class="inline-block">' +
                            '<input type="hidden" name="_token" value="' + CSRF + '">' +
                            '<input type="hidden" name="_method" value="DELETE">' +
                            '<button type="submit" class="text-[11px] px-2.5 py-1 bg-red-50 text-red-600 rounded-lg hover:bg-red-100 whitespace-nowrap">Hapus</button>' +
                        '</form>';
                    return '<div class="flex items-center gap-1.5 flex-wrap aksi-cell">' + detailLink + deleteForm + '</div>';
                }
            }
        ],
        layout: {
            topStart: 'pageLength',
            topEnd: 'search',
            bottomStart: 'info',
            bottomEnd: 'paging'
        },
        language: {
            search: '',
            searchPlaceholder: 'Cari kode / pasien / agama...',
            lengthMenu: 'Tampilkan _MENU_',
            info: 'Menampilkan _START_–_END_ dari _TOTAL_ permohonan',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(difilter dari _MAX_ total)',
            zeroRecords: '',
            emptyTable: '',
            loadingRecords: 'Memuat...',
            processing: 'Memuat...',
            paginate: { first: '«', last: '»', next: '›', previous: '‹' }
        }
    });

    // Filter wiring
    function applyFilters() {
        table.ajax.reload();
        updatePdfLink();
    }
    document.getElementById('filter-apply')?.addEventListener('click', applyFilters);
    document.getElementById('filter-status')?.addEventListener('change', applyFilters);
    document.getElementById('filter-date-from')?.addEventListener('change', applyFilters);
    document.getElementById('filter-date-to')?.addEventListener('change', applyFilters);

    function updatePdfLink() {
        const status = document.getElementById('filter-status')?.value || '';
        const df = document.getElementById('filter-date-from')?.value || '';
        const dt = document.getElementById('filter-date-to')?.value || '';
        const params = new URLSearchParams();
        if (status) params.set('status', status);
        if (df) params.set('date_from', df);
        if (dt) params.set('date_to', dt);
        const base = '{{ route('admin.bimbingan-rohani.pdf') }}';
        const link = document.getElementById('pdf-link');
        if (link) link.href = base + (params.toString() ? '?' + params.toString() : '');
    }

    window.addEventListener('resize', function () {
        if (window.innerWidth >= 768) table.columns.adjust();
    });
})();
</script>
@endpush

@endsection

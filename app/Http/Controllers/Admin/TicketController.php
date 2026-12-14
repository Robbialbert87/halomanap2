<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AppNotification;
use App\Models\Ticket;
use App\Models\Room;
use App\Models\ReportCategory;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with(['room.unit', 'category'])
            ->orderBy('created_at', 'desc');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by unit (via room)
        if ($request->filled('unit_id')) {
            $query->whereHas('room', function ($q) use ($request) {
                $q->where('unit_id', $request->unit_id);
            });
        }

        // Search by ticket number or title
        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('ticket_number', 'like', '%' . $request->search . '%')
                  ->orWhere('title', 'like', '%' . $request->search . '%')
                  ->orWhere('reporter_name', 'like', '%' . $request->search . '%');
            });
        }

        $tickets = $query->paginate(7)->withQueryString()->onEachSide(2);
        $units = Unit::orderBy('nama')->get();
        $categories = ReportCategory::orderBy('name')->get();

        return view('admin.tickets.index', compact('tickets', 'units', 'categories'));
    }

    public function mobileSearch(Request $request)
    {
        $query = Ticket::with(['room.unit', 'category'])->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function ($q) use ($s) {
                $q->where('ticket_number', 'like', "%{$s}%")
                  ->orWhere('title', 'like', "%{$s}%")
                  ->orWhere('reporter_name', 'like', "%{$s}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('unit_id')) {
            $query->whereHas('room', function ($q) use ($request) {
                $q->where('unit_id', $request->unit_id);
            });
        }

        $perPage = 7;
        $page    = max((int) $request->input('page', 1), 1);
        $tickets = $query->paginate($perPage, ['*'], 'page', $page)->withQueryString();

        $statusMap = [
            'NEW'                 => ['label' => 'Baru',     'class' => 'bg-yellow-100 text-yellow-700'],
            'TERVERIFIKASI'       => ['label' => 'Terverifikasi', 'class' => 'bg-cyan-100 text-cyan-700'],
            'IN_PROGRESS'         => ['label' => 'Diproses', 'class' => 'bg-blue-100 text-blue-700'],
            'DONE'                => ['label' => 'Selesai',  'class' => 'bg-green-100 text-green-700'],
            'REJECTED'            => ['label' => 'Ditolak',  'class' => 'bg-red-100 text-red-700'],
            'Diproses'            => ['label' => 'Diproses', 'class' => 'bg-blue-100 text-blue-700'],
            'Menunggu Verifikasi' => ['label' => 'Menunggu Verifikasi', 'class' => 'bg-purple-100 text-purple-700'],
            'Selesai'             => ['label' => 'Selesai',  'class' => 'bg-green-100 text-green-700'],
        ];

        $html = view('admin.tickets._mobile_list', compact('tickets', 'statusMap'))->render();

        return response()->json([
            'html'      => $html,
            'has_more'  => $tickets->hasMorePages(),
            'next_page' => $tickets->currentPage() + 1,
            'total'     => $tickets->total(),
            'shown'     => $tickets->lastItem() ?? 0,
        ]);
    }

    public function dataTable(Request $request)
    {
        $query = Ticket::query()
            ->with(['room.unit', 'category'])
            ->leftJoin('rooms', 'rooms.id', '=', 'tickets.room_id')
            ->leftJoin('units', 'units.id', '=', 'rooms.unit_id')
            ->leftJoin('report_categories', 'report_categories.id', '=', 'tickets.category_id')
            ->select('tickets.*');

        $recordsTotal = (clone $query)->count();

        if ($search = $request->input('search.value')) {
            $query->where(function ($q) use ($search) {
                $q->where('tickets.ticket_number', 'like', "%{$search}%")
                  ->orWhere('tickets.title', 'like', "%{$search}%")
                  ->orWhere('tickets.reporter_name', 'like', "%{$search}%");
            });
        }

        $likeColumns = [
            0 => 'tickets.ticket_number',
            1 => 'tickets.reporter_name',
            2 => 'tickets.title',
        ];
        $exactColumns = [
            3 => 'units.id',
            4 => 'report_categories.id',
            5 => 'tickets.type',
            6 => 'tickets.status',
        ];

        foreach ($likeColumns as $idx => $column) {
            $value = $request->input("columns.{$idx}.search.value");
            if ($value !== null && $value !== '') {
                $query->where($column, 'like', "%{$value}%");
            }
        }

        foreach ($exactColumns as $idx => $column) {
            $value = $request->input("columns.{$idx}.search.value");
            if ($value !== null && $value !== '') {
                $query->where($column, $value);
            }
        }

        $recordsFiltered = (clone $query)->count();

        $orderColumns = [
            0 => 'tickets.ticket_number',
            1 => 'tickets.reporter_name',
            2 => 'tickets.title',
            3 => 'units.nama',
            4 => 'report_categories.name',
            5 => 'tickets.type',
            6 => 'tickets.status',
            7 => 'tickets.created_at',
        ];
        $orderIdx = (int) $request->input('order.0.column');
        $orderDir = $request->input('order.0.dir', 'desc') === 'asc' ? 'asc' : 'desc';
        if (isset($orderColumns[$orderIdx])) {
            $query->orderBy($orderColumns[$orderIdx], $orderDir);
        } else {
            $query->orderBy('tickets.created_at', 'desc');
        }

        $start  = (int) $request->input('start', 0);
        $length = (int) $request->input('length', 10);
        if ($length < 0) {
            $length = max($recordsFiltered, 1);
        }

        $tickets = $query->offset($start)->limit($length)->get();

        $data = $tickets->map(function ($ticket) {
            return [
                'id'             => $ticket->id,
                'ticket_number'  => $ticket->ticket_number,
                'is_anonymous'   => (bool) $ticket->is_anonymous,
                'reporter_name'  => $ticket->reporter_name,
                'reporter_phone' => $ticket->reporter_phone,
                'title'          => $ticket->title,
                'unit_nama'      => $ticket->room->unit->nama ?? '-',
                'room_name'      => $ticket->room->name ?? '-',
                'category_name'  => $ticket->category->name ?? '-',
                'type'           => $ticket->type,
                'status'         => $ticket->status,
                'created_date'   => $ticket->created_at->format('d M Y'),
                'created_time'   => $ticket->created_at->format('H:i'),
            ];
        })->values();

        return response()->json([
            'draw'            => (int) $request->input('draw', 1),
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $data,
        ]);
    }

    public function show(string $id)
    {
        $ticket = Ticket::with([
            'room.unit', 'category', 'histories.user', 'comments.user', 
            'attachments.user', 'disposition.unit', 'disposition.headUser',
            'workflows.fromUser', 'workflows.toUser', 'workflows.toUnit', 'workflows.toJabatan'
        ])->findOrFail($id);
        
        // Mark notification as seen when admin views the ticket
        if (in_array($ticket->status, ['NEW', 'DONE', 'Selesai']) && !$ticket->notification_seen_at) {
            $ticket->update(['notification_seen_at' => now()]);
        }

        // Mark AppNotifications as read for this user & ticket
        AppNotification::where('user_id', auth()->id())
            ->where('data->ticket_id', $ticket->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
        
        $units = \App\Models\Unit::orderBy('nama')->get();
        $headUsers = \App\Models\User::orderBy('nama')->get();
        $jabatans = \App\Models\Jabatan::where('status', 'active')->orderBy('nama')->get();

        return view('admin.tickets.show', compact('ticket', 'units', 'headUsers', 'jabatans'));
    }

    public function verify(Request $request, string $id)
    {
        $ticket = Ticket::findOrFail($id);

        if ($ticket->status !== 'NEW') {
            return redirect()->back()->with('error', 'Hanya pengaduan dengan status Baru yang dapat diverifikasi.');
        }

        $ticket->update(['status' => 'TERVERIFIKASI']);

        $ticket->histories()->create([
            'user_id'    => auth()->id(),
            'old_status' => 'NEW',
            'new_status' => 'TERVERIFIKASI',
            'notes'      => 'Pengaduan diverifikasi oleh Admin.' . ($request->notes ? ' Catatan: ' . $request->notes : ''),
        ]);

        return redirect()->route('admin.tickets.show', $ticket->id)
            ->with('success', 'Pengaduan #' . $ticket->ticket_number . ' berhasil diverifikasi.');
    }

    public function reject(Request $request, string $id)
    {
        $request->validate(['notes' => 'nullable|string']);

        $ticket = Ticket::findOrFail($id);

        if ($ticket->status !== 'NEW') {
            return redirect()->back()->with('error', 'Hanya pengaduan dengan status Baru yang dapat ditolak.');
        }

        $ticket->update(['status' => 'REJECTED']);

        $ticket->histories()->create([
            'user_id'    => auth()->id(),
            'old_status' => 'NEW',
            'new_status' => 'REJECTED',
            'notes'      => 'Pengaduan ditolak oleh Admin.' . ($request->notes ? ' Alasan: ' . $request->notes : ''),
        ]);

        $ticket->workflows()->create([
            'from_user_id' => auth()->id(),
            'action'       => 'ditolak',
            'komentar'     => $request->notes,
            'status'       => 'ditutup',
        ]);

        return redirect()->route('admin.tickets.show', $ticket->id)
            ->with('success', 'Pengaduan #' . $ticket->ticket_number . ' ditolak.');
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|in:NEW,TERVERIFIKASI,IN_PROGRESS,DONE,REJECTED',
            'notes' => 'nullable|string',
        ]);

        $ticket = Ticket::findOrFail($id);
        $oldStatus = $ticket->status;
        $newStatus = $request->status;

        if ($oldStatus !== $newStatus) {
            $ticket->update(['status' => $newStatus]);

            $ticket->histories()->create([
                'user_id'    => auth()->id(),
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'notes'      => $request->notes,
            ]);

            if ($newStatus === 'DONE') {
                $ticket->update(['notification_seen_at' => null]);
                $ticket->workflows()->create([
                    'from_user_id' => auth()->id(),
                    'action'       => 'selesai',
                    'komentar'     => $request->notes,
                    'status'       => 'selesai',
                ]);
            } elseif ($newStatus === 'REJECTED') {
                $ticket->workflows()->create([
                    'from_user_id' => auth()->id(),
                    'action'       => 'ditolak',
                    'komentar'     => $request->notes,
                    'status'       => 'ditutup',
                ]);
            }
        }

        return redirect()->route('admin.tickets.show', $ticket->id)
            ->with('success', 'Status pengaduan berhasil diperbarui.');
    }

    public function create()
    {
        $units      = Unit::where('status', 'active')->orderBy('nama')->get();
        $rooms      = Room::orderBy('name')->get()->groupBy('unit_id');
        $categories = ReportCategory::orderBy('name')->get();

        return view('admin.tickets.create', compact('units', 'rooms', 'categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'type'           => 'required|in:Pengaduan,Survei,Apresiasi,Informasi',
            'unit_id'        => 'required|exists:units,id',
            'room_id'        => 'required|exists:rooms,id',
            'category_id'    => 'required|exists:report_categories,id',
            'reporter_name'  => 'required|string|max:255',
            'reporter_phone' => 'required|string|max:20',
            'title'          => 'required|string|max:255',
            'description'    => 'required|string|min:10',
            'attachment'     => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|mimetypes:image/jpeg,image/png,image/webp,application/pdf|max:20480',
        ], [
            'attachment.file'      => 'Lampiran harus berupa file yang valid.',
            'attachment.mimes'     => 'Format lampiran harus JPG, PNG, WebP, atau PDF.',
            'attachment.mimetypes' => 'Format lampiran harus JPG, PNG, WebP, atau PDF.',
            'attachment.max'       => 'Ukuran lampiran maksimal 20 MB.',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            if ($file->isValid()) {
                $mime = strtolower($file->getMimeType() ?? '');
                $ext = match ($mime) {
                    'image/jpeg', 'image/jpg' => 'jpg',
                    'image/png'               => 'png',
                    'image/webp'              => 'webp',
                    'application/pdf'         => 'pdf',
                    default                   => null,
                };
                if ($ext === null) {
                    return back()->withErrors(['attachment' => 'Format lampiran tidak diizinkan. Gunakan JPG, PNG, WebP, atau PDF.'])->withInput();
                }
                $filename = Str::random(40) . '.' . $ext;
                Storage::disk('public')->put('attachments/' . $filename, $file->get());
                $attachmentPath = 'attachments/' . $filename;
            }
        }

        $datePrefix = Carbon::now()->format('ymd');
        $lastTicket = Ticket::where('ticket_number', 'like', 'HM' . $datePrefix . '%')
            ->orderBy('id', 'desc')->first();
        $sequence = 1;
        if ($lastTicket) {
            $lastSequence = (int) substr($lastTicket->ticket_number, -4);
            $sequence = $lastSequence + 1;
        }
        $ticketNumber = 'HM' . $datePrefix . str_pad($sequence, 4, '0', STR_PAD_LEFT);

        $ticket = Ticket::create([
            'ticket_number'  => $ticketNumber,
            'type'           => $request->type,
            'category_id'    => $request->category_id,
            'room_id'        => $request->room_id,
            'is_anonymous'   => false,
            'reporter_name'  => $request->reporter_name,
            'reporter_phone' => $request->reporter_phone,
            'title'          => $request->title,
            'description'    => $request->description,
            'attachment_path'=> $attachmentPath,
            'status'         => 'NEW',
        ]);

        $ticket->histories()->create([
            'user_id'    => auth()->id(),
            'old_status' => '-',
            'new_status' => 'NEW',
            'notes'      => 'Pengaduan dibuat oleh Admin (' . auth()->user()->nama . ') atas nama ' . $request->reporter_name,
        ]);

        return redirect()->route('admin.tickets.show', $ticket->id)
            ->with('success', 'Pengaduan #' . $ticket->ticket_number . ' berhasil dibuat.');
    }

    public function edit(string $id) {}

    public function destroy(string $id)
    {
        $ticket = Ticket::findOrFail($id);

        AppNotification::where('data->ticket_id', $ticket->id)->delete();

        $ticket->delete();

        return redirect()->route('admin.tickets.index')
            ->with('success', 'Pengaduan #' . $ticket->ticket_number . ' berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\File as OrderFile;
use App\Models\Order;
use App\Models\OrderQa;
use App\Models\OrderRevision;
use App\Models\Task;
use App\Models\User;
use App\Notifications\OrderCreatedNotification;
use App\Notifications\OrderFileUploadedNotification;
use App\Notifications\OrderQaAddedNotification;
use App\Notifications\RevisionAssignedNotification;
use App\Notifications\TaskAssignedNotification;
use App\Services\GoogleDriveService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function __construct(protected GoogleDriveService $driveService) {}

    // ─── Helper: DB se enum values fetch karo ────────────────────────────────
    // Kisi bhi table ki kisi bhi enum column ki values nikaalta hai
    private function getEnumValues(string $table, string $column): array
    {
        $result = DB::select("SHOW COLUMNS FROM `{$table}` WHERE Field = ?", [$column]);

        if (empty($result)) return [];

        // Type string aisi hoti hai: enum('Val1','Val2','Val3')
        preg_match('/^enum\((.+)\)$/', $result[0]->Type, $matches);

        if (empty($matches[1])) return [];

        // Quotes hata ke array banao
        return array_map(
            fn($v) => trim($v, "'"),
            explode(',', $matches[1])
        );
    }

    // ─── Create form ──────────────────────────────────────────────────────────

    public function create()
    {
        // Sare users — team members mein sab aayenge
        $teamMembers = User::orderBy('name')->get();

        // Departments — client dropdown mein departments aayenge
        $departments = \App\Models\Department::orderBy('name')->get();

        // Enum values DB se fetch karo — hardcode nahi
        $serviceTypes      = $this->getEnumValues('orders', 'service_type');
        $productTypes      = $this->getEnumValues('orders', 'product_type');
        $academicLevels    = $this->getEnumValues('orders', 'academic_level');
        $referencingStyles = $this->getEnumValues('orders', 'referencing_style');
        $languageStyles    = $this->getEnumValues('orders', 'preferred_language_style');
        $statusOptions     = $this->getEnumValues('orders', 'status');

        return view('orders.create', compact(
            'teamMembers',
            'departments',
            'serviceTypes',
            'productTypes',
            'academicLevels',
            'referencingStyles',
            'languageStyles',
            'statusOptions'
        ));
    }

    // ─── Store order ──────────────────────────────────────────────────────────

    public function store(Request $request)
    {
        $request->validate([
            'ordertitle'     => 'required|string|max:255',
            // 'client'         => 'required',
            'department_id' => 'nullable|exists:departments,id',
            'progress'       => 'nullable|integer|min:0|max:100',
            'teammember'     => 'nullable|array',
            'teammember.*'   => 'exists:users,id',
            'service'        => 'required|string',
            'product'        => 'required|string',
            'writerteam'     => 'nullable|string',
            'finaldeadline'  => 'required|string',
            'writerdeadline' => 'required|string',
            'numofpage'      => 'required|integer|min:1',
            'alevel'         => 'required|string',
            'sarea'          => 'required|string',
            'style'          => 'required|string',
            'numofreference' => 'required|integer|min:0',
            'preflanguage'   => 'required|string',
            'signed'         => 'required|string|max:250',
            'ordercountry'   => 'required|string',
            'description'    => 'required|string',
            'files.*'        => 'nullable|file|max:102400',
            'filenames.*'    => 'nullable|string',
            'file_descriptions'      => 'nullable|array',
            'file_descriptions.*'    => 'nullable|string|max:1000',
            'open_to_freelancers'    => 'nullable|boolean',
        ]);

        DB::beginTransaction();

        try {
            $creator = Auth::user();

            [$finalStart, $finalEnd]   = $this->parseDateRange($request->finaldeadline);
            [$writerStart, $writerEnd] = $this->parseDateRange($request->writerdeadline);

            $order = Order::create([
                'order_id'                 => Order::generateOrderId(),
                'order_title'              => $request->ordertitle,
                'department_id'            => $request->department_id,
                'progress'                 => $request->progress ?? 0,
                'status'                   => 'Active',
                'open_to_freelancers'      => $request->boolean('open_to_freelancers'),
                'start_date'               => now(),
                'deadline'                 => $finalEnd,
                'writer_deadline'          => $writerEnd,
                'service_type'             => $request->service,
                'product_type'             => $request->product,
                'writer_team'              => $request->writerteam,
                'number_of_pages'          => $request->numofpage,
                'academic_level'           => $request->alevel,
                'subject_area'             => $request->sarea,
                'referencing_style'        => $request->style,
                'number_of_references'     => $request->numofreference,
                'preferred_language_style' => $request->preflanguage,
                'description'              => $request->description,
                'signed'                   => $request->signed,
                'order_country'            => $request->ordercountry,
                'user_id'                  => $creator->id,
            ]);

            // Team members
            if ($request->filled('teammember')) {
                $pivotData = [];
                foreach ($request->teammember as $memberId) {
                    $pivotData[$memberId] = ['assigned_role' => null, 'status' => 'pending'];
                }
                $order->teamMembers()->sync($pivotData);
            }

            // Google Drive upload
            $filesCount = 0;

            if ($request->hasFile('files')) {
                $folderId = $this->driveService->getOrCreateOrderFolder((string) $order->id);

                foreach ($request->file('files') as $index => $file) {
                    $customName = $request->filenames[$index] ?? $file->getClientOriginalName();

                    $fileDescription = $request->file_descriptions[$index] ?? null;

                    $driveResult = $this->driveService->uploadFile(
                        $file->getRealPath(),
                        $customName,
                        $file->getMimeType(),
                        $folderId
                    );

                    $order->files()->create([
                        'file_name'        => $file->getClientOriginalName(),
                        'file_name_user'   => $customName,
                        'uploaded_date'    => now(),
                        'uploaded_user'    => $creator->id,
                        'file_size'        => $file->getSize(),
                        'file_url'         => $driveResult['file_url'],
                        'file_description' => $fileDescription,
                    ]);

                    $filesCount++;
                }
            }

            DB::commit();

            $this->writeOrderLog($order, $creator, $filesCount, count($request->teammember ?? []));
            $this->sendOrderNotifications($order);

            return response()->json([
                'success'   => true,
                'message'   => 'Order created successfully!',
                'order_ref' => $order->order_id,
                'redirect'  => route('orders.show', $order->id),
            ]);
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Order creation failed: ' . $e->getMessage(), ['trace' => $e->getTraceAsString()]);

            return response()->json([
                'success' => false,
                'message' => 'Order creation failed. Please try again.',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }

    // ─── .txt Log ─────────────────────────────────────────────────────────────

    protected function writeOrderLog(Order $order, $actor, int $filesCount = 0, int $teamCount = 0, string $action = 'Order Created'): void
    {
        $filename = 'order-logs/' .
            optional($order->created_at ?? now())->format('Y') . '/' .
            optional($order->created_at ?? now())->format('F') . '/' .
            $order->order_id . '.txt';

        $actorName = $actor?->name ?? 'System';
        $actorId   = $actor?->id ?? 'N/A';

        $line = implode(' | ', [
            now()->format('d-M-Y H:i:s'),
            "ACTION: {$action}",
            "ORDER: {$order->order_id}",
            "TITLE: " . str_replace(["\r", "\n", "|"], ' ', $order->order_title),
            "BY: {$actorName} (ID:{$actorId})",
            "FILES: {$filesCount}",
            "TEAM: {$teamCount}",
            "STATUS: {$order->status}",
            "DEADLINE: " . (optional($order->deadline)->format('d-M-Y H:i') ?? 'N/A'),
        ]);

        Storage::append($filename, $line);
    }

    // ─── Notifications ────────────────────────────────────────────────────────

    protected function sendOrderNotifications(Order $order): void
    {
        $notified = collect();

        $teamMembers = $order->teamMembers;
        if ($teamMembers->isNotEmpty()) {
            Notification::send($teamMembers, new OrderCreatedNotification($order, 'team_member'));
            $notified = $notified->merge($teamMembers->pluck('id'));
        }

        if ($order->department_id) {
            $deptClients = User::whereHas('roles', fn($q) => $q->where('name', 'Client'))
                ->where('department_id', $order->department_id)
                ->whereNotIn('id', $notified->toArray())
                ->get();

            if ($deptClients->isNotEmpty()) {
                Notification::send($deptClients, new OrderCreatedNotification($order, 'department'));
                $notified = $notified->merge($deptClients->pluck('id'));
            }

            $managers = User::whereHas('roles', fn($q) => $q->where('name', 'Manager'))
                ->where('department_id', $order->department_id)
                ->whereNotIn('id', $notified->toArray())
                ->get();

            if ($managers->isNotEmpty()) {
                Notification::send($managers, new OrderCreatedNotification($order, 'manager'));
            }
        }
    }

    // ─── Helpers ──────────────────────────────────────────────────────────────

    protected function parseDateRange(string $value): array
    {
        $parts = explode(' - ', $value);
        $start = \Carbon\Carbon::createFromFormat('d M Y h:i A', trim($parts[0]));
        $end   = \Carbon\Carbon::createFromFormat('d M Y h:i A', trim($parts[1]));
        return [$start, $end];
    }

    // ─── CRUD ─────────────────────────────────────────────────────────────────

    public function index()
    {
        $user = auth()->user();

        $ordersQuery = Order::with(['department', 'teamMembers', 'user'])
            ->latest();

        /*
         |--------------------------------------------------------------------------
         | Orders Listing Visibility
         |--------------------------------------------------------------------------
         | Admin      => sab orders
         | Manager    => apne department ke orders
         | Client     => apne department ke orders
         | Freelancer => sirf assigned/accepted orders
         | Writer     => sirf assigned orders
         | QA         => sirf assigned orders
         | Other      => sirf assigned orders
         */

        if ($user->hasRole('Admin')) {
            // Admin sab orders dekhega.
        } elseif ($user->hasAnyRole(['Manager', 'Client'])) {
            $ordersQuery->where('department_id', $user->department_id);
        } elseif ($user->hasRole('QA')) {
            $ordersQuery->whereIn('progress', [90, 100]);
        } else {
            $ordersQuery->whereHas('teamMembers', function ($q) use ($user) {
                $q->where('users.id', $user->id)
                    ->whereIn('order_team_members.status', ['pending', 'accepted']);
            });
        }

        if ($search = request('search')) {
            $ordersQuery->where(function ($q) use ($search) {
                $q->where('order_id', 'like', "%$search%")
                    ->orWhere('order_title', 'like', "%$search%")
                    ->orWhereHas('department', fn($d) => $d->where('name', 'like', "%$search%"));
            });
        }

        if ($status = request('status')) {
            $ordersQuery->where('status', $status);
        }

        if ($range = request('date_range')) {
            if (str_contains($range, ' to ')) {
                [$start, $end] = explode(' to ', $range);
                $ordersQuery->whereBetween('created_at', [
                    Carbon::parse($start)->startOfDay(),
                    Carbon::parse($end)->endOfDay(),
                ]);
            }
        }

        $perPage = request('per_page', 10);
        $orders = $ordersQuery->paginate($perPage)->appends(request()->query());
        return view('orders.index', compact('orders'));
    }

    // public function show(Order $order)
    // {
    //     $logFile = 'order-logs/' . $order->created_at->format('Y') . '/' . $order->created_at->format('F') . '/' . $order->order_id . '.txt';
    //     $logContent = Storage::exists($logFile) ? Storage::get($logFile) : 'No logs yet.';
    //     return view('orders.show', compact('order', 'logContent'));
    // }

    private function canAccessOrder(Order $order): bool
    {
        $user = auth()->user();

        if ($user->hasRole('Admin')) {
            return true;
        }

        if ($user->hasAnyRole(['Manager', 'Client'])) {
            return (int) $order->department_id === (int) $user->department_id;
        }

        if ($user->hasRole('QA')) {
            return in_array((int) $order->progress, [90, 100], true);
        }

        return $order->teamMembers()
            ->where('users.id', $user->id)
            ->whereIn('order_team_members.status', ['pending', 'accepted'])
            ->exists();
    }
    public function show(Order $order)
    {
        if (!$this->canAccessOrder($order)) {
            return redirect()->route('orders.index');
        }
        $order->load([
            'department',
            'user',
            'teamMembers',
            'files.uploader',
            'tasks.creator',
            'tasks.assignee',
            'revisions.assignee',
            'revisions.creator',
            'qas.user',
        ]);

        $logFile = 'order-logs/' .
            optional($order->created_at)->format('Y') . '/' .
            optional($order->created_at)->format('F') . '/' .
            $order->order_id . '.txt';

        $logContent = Storage::exists($logFile)
            ? Storage::get($logFile)
            : '';

        $logRows = collect(preg_split("/\r\n|\n|\r/", trim($logContent)))
            ->filter()
            ->map(function ($line, $index) {
                $parts = array_map('trim', explode('|', $line));

                $date = $parts[0] ?? 'N/A';

                $data = [
                    'action'   => 'Log',
                    'order'    => 'N/A',
                    'title'    => 'N/A',
                    'by'       => 'N/A',
                    'files'    => '0',
                    'team'     => '0',
                    'status'   => 'N/A',
                    'deadline' => 'N/A',
                    'raw'      => $line,
                ];

                foreach ($parts as $part) {
                    if (!str_contains($part, ':')) {
                        continue;
                    }

                    [$key, $value] = array_map('trim', explode(':', $part, 2));
                    $key = strtolower($key);

                    if ($key === 'action') {
                        $data['action'] = $value;
                    }

                    if ($key === 'order') {
                        $data['order'] = $value;
                    }

                    if ($key === 'title') {
                        $data['title'] = $value;
                    }

                    if ($key === 'by') {
                        $data['by'] = $value;
                    }

                    if ($key === 'files') {
                        $data['files'] = $value;
                    }

                    if ($key === 'team') {
                        $data['team'] = $value;
                    }

                    if ($key === 'status') {
                        $data['status'] = $value;
                    }

                    if ($key === 'deadline') {
                        $data['deadline'] = $value;
                    }
                }

                return [
                    'no'       => $index + 1,
                    'date'     => $date,
                    'action'   => $data['action'],
                    'order'    => $data['order'],
                    'title'    => $data['title'],
                    'by'       => $data['by'],
                    'files'    => $data['files'],
                    'team'     => $data['team'],
                    'status'   => $data['status'],
                    'deadline' => $data['deadline'],
                    'raw'      => $data['raw'],
                ];
            })
            ->values();

        return view('orders.show', compact('order', 'logContent', 'logRows'));
    }

    public function storeRevision(Request $request, Order $order)
    {
        $request->validate([
            'revision_title'       => 'required|string|max:255',
            'revision_description' => 'required|string',
            'posted_date'          => 'nullable|date',
            'deadline'             => 'nullable|date',
            'status'               => 'required|in:Pending,Completed,Not Started,In Progress',
            'assigned_to'          => 'required|exists:users,id',
        ]);

        DB::beginTransaction();

        try {
            $revision = OrderRevision::create([
                'order_id'     => $order->id,
                'title'        => $request->revision_title,
                'description'  => $request->revision_description,
                'posted_date'  => $request->posted_date ? Carbon::parse($request->posted_date) : now(),
                'deadline'     => $request->deadline ? Carbon::parse($request->deadline) : null,
                'status'       => $request->status,
                'assigned_to'  => $request->assigned_to,
                'created_by'   => auth()->id(),
            ]);

            $order->update([
                'status' => 'Revision',
            ]);

            $assignee = User::find($request->assigned_to);

            if ($assignee) {
                $assignee->notify(new RevisionAssignedNotification($revision));
            }

            $this->writeOrderLog(
                $order->fresh(),
                auth()->user(),
                0,
                $order->teamMembers()->count(),
                'Revision Added'
            );

            DB::commit();

            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'Revision added successfully. Order status changed to Revision.');
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Revision create failed: ' . $e->getMessage(), [
                'order_id' => $order->id,
            ]);

            return back()
                ->withInput()
                ->with('error', 'Revision could not be added. Please try again.');
        }
    }

    public function updateRevision(Request $request, Order $order, OrderRevision $revision)
    {
        abort_unless($revision->order_id === $order->id, 404);

        $request->validate([
            'revision_title'       => 'required|string|max:255',
            'revision_description' => 'required|string',
            'posted_date'          => 'nullable|date',
            'deadline'             => 'nullable|date',
            'status'               => 'required|in:Pending,Completed,Not Started,In Progress',
            'assigned_to'          => 'required|exists:users,id',
        ]);

        DB::beginTransaction();

        try {
            $oldAssignedTo = $revision->assigned_to;

            $revision->update([
                'title'        => $request->revision_title,
                'description'  => $request->revision_description,
                'posted_date'  => $request->posted_date ? Carbon::parse($request->posted_date) : $revision->posted_date,
                'deadline'     => $request->deadline ? Carbon::parse($request->deadline) : null,
                'status'       => $request->status,
                'assigned_to'  => $request->assigned_to,
            ]);

            $order->update([
                'status' => 'Revision',
            ]);

            if ((int) $oldAssignedTo !== (int) $request->assigned_to) {
                $assignee = User::find($request->assigned_to);

                if ($assignee) {
                    $assignee->notify(new RevisionAssignedNotification($revision->fresh()));
                }
            }

            $this->writeOrderLog(
                $order->fresh(),
                auth()->user(),
                0,
                $order->teamMembers()->count(),
                'Revision Updated'
            );

            DB::commit();

            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'Revision updated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Revision update failed: ' . $e->getMessage(), [
                'order_id'    => $order->id,
                'revision_id' => $revision->id,
            ]);

            return back()
                ->withInput()
                ->with('error', 'Revision could not be updated. Please try again.');
        }
    }

    public function destroyRevision(Order $order, OrderRevision $revision)
    {
        abort_unless($revision->order_id === $order->id, 404);

        DB::beginTransaction();

        try {
            $revision->delete();

            $this->writeOrderLog(
                $order->fresh(),
                auth()->user(),
                0,
                $order->teamMembers()->count(),
                'Revision Deleted'
            );

            DB::commit();

            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'Revision deleted successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Revision delete failed: ' . $e->getMessage(), [
                'order_id'    => $order->id,
                'revision_id' => $revision->id,
            ]);

            return back()
                ->with('error', 'Revision could not be deleted. Please try again.');
        }
    }
    public function edit(Order $order)
    {
        $order->load(['teamMembers', 'department']);

        $teamMembers = User::orderBy('name')->get();
        $departments = Department::orderBy('name')->get();

        $serviceTypes      = $this->getEnumValues('orders', 'service_type');
        $productTypes      = $this->getEnumValues('orders', 'product_type');
        $academicLevels    = $this->getEnumValues('orders', 'academic_level');
        $referencingStyles = $this->getEnumValues('orders', 'referencing_style');
        $languageStyles    = $this->getEnumValues('orders', 'preferred_language_style');
        $statusOptions     = $this->getEnumValues('orders', 'status');

        $selectedTeamMembers = $order->teamMembers->pluck('id')->toArray();

        return view('orders.edit', compact(
            'order',
            'teamMembers',
            'departments',
            'serviceTypes',
            'productTypes',
            'academicLevels',
            'referencingStyles',
            'languageStyles',
            'statusOptions',
            'selectedTeamMembers'
        ));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'ordertitle'          => 'required|string|max:255',
            'department_id'       => 'nullable|exists:departments,id',
            'progress'            => 'nullable|integer|min:0|max:100',
            'status'              => 'required|string',
            'teammember'          => 'nullable|array',
            'teammember.*'        => 'exists:users,id',
            'service'             => 'required|string',
            'product'             => 'required|string',
            'finaldeadline'       => 'required|string',
            'writerdeadline'      => 'required|string',
            'numofpage'           => 'required|integer|min:1',
            'alevel'              => 'required|string',
            'sarea'               => 'required|string',
            'style'               => 'required|string',
            'numofreference'      => 'required|integer|min:0',
            'preflanguage'        => 'required|string',
            'signed'              => 'required|string|max:250',
            'ordercountry'        => 'required|string|max:250',
            'description'         => 'required|string',
            'open_to_freelancers' => 'nullable|boolean',
        ]);

        DB::beginTransaction();

        try {
            $finalDeadline = Carbon::createFromFormat('d M Y h:i A', trim($request->finaldeadline));
            $writerDeadline = Carbon::createFromFormat('d M Y h:i A', trim($request->writerdeadline));

            $order->update([
                'order_title'              => $request->ordertitle,
                'department_id'            => $request->department_id,
                'progress'                 => $request->progress ?? 0,
                'status'                   => $request->status,
                'open_to_freelancers'      => $request->boolean('open_to_freelancers'),
                'deadline'                 => $finalDeadline,
                'writer_deadline'          => $writerDeadline,
                'service_type'             => $request->service,
                'product_type'             => $request->product,
                'number_of_pages'          => $request->numofpage,
                'academic_level'           => $request->alevel,
                'subject_area'             => $request->sarea,
                'referencing_style'        => $request->style,
                'number_of_references'     => $request->numofreference,
                'preferred_language_style' => $request->preflanguage,
                'description'              => $request->description,
                'signed'                   => $request->signed,
                'order_country'            => $request->ordercountry,
            ]);

            $selectedMembers = $request->teammember ?? [];

            $existingMembers = $order->teamMembers()
                ->get()
                ->keyBy('id');

            $pivotData = [];

            foreach ($selectedMembers as $memberId) {
                $oldMember = $existingMembers->get((int) $memberId);

                $pivotData[$memberId] = [
                    'assigned_role' => $oldMember?->pivot?->assigned_role,
                    'status'        => $oldMember?->pivot?->status ?? 'pending',
                ];
            }

            $order->teamMembers()->sync($pivotData);

            DB::commit();

            $this->writeOrderLog(
                $order->fresh(),
                Auth::user(),
                0,
                count($selectedMembers),
                'Order Updated'
            );

            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'Order updated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Order update failed: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'trace'    => $e->getTraceAsString(),
            ]);

            return back()
                ->withInput()
                ->with('error', 'Order update failed. Please try again.');
        }
    }

    public function storeTask(Request $request, Order $order)
    {
        $request->validate([
            'task_name'        => 'required|string|max:255',
            'task_description' => 'nullable|string',
            'assigned_to'      => 'required|exists:users,id',
            'priority'         => 'required|in:Low,Medium,High',
            'status'           => 'required|in:In Progress,Pending,Completed,Not Started',
            'due_date'         => 'nullable|date',
        ]);

        DB::beginTransaction();

        try {
            $task = Task::create([
                'order_id'          => $order->id,
                'task_name'         => $request->task_name,
                'task_description'  => $request->task_description,
                'assigned_to'       => $request->assigned_to,
                'priority'          => $request->priority,
                'status'            => $request->status,
                'due_date'          => $request->due_date ? Carbon::parse($request->due_date) : null,
                'created_by'        => auth()->id(),
            ]);

            $assignee = User::find($request->assigned_to);

            if ($assignee) {
                $assignee->notify(new TaskAssignedNotification($task));
            }

            $this->writeOrderLog(
                $order->fresh(),
                auth()->user(),
                0,
                $order->teamMembers()->count(),
                'Task Created'
            );

            DB::commit();

            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'Task created successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Task create failed: ' . $e->getMessage(), [
                'order_id' => $order->id,
            ]);

            return back()
                ->withInput()
                ->with('error', 'Task could not be created. Please try again.');
        }
    }

    public function updateTask(Request $request, Order $order, Task $task)
    {
        abort_unless($task->order_id === $order->id, 404);

        $request->validate([
            'task_name'        => 'required|string|max:255',
            'task_description' => 'nullable|string',
            'assigned_to'      => 'required|exists:users,id',
            'priority'         => 'required|in:Low,Medium,High',
            'status'           => 'required|in:In Progress,Pending,Completed,Not Started',
            'due_date'         => 'nullable|date',
        ]);

        DB::beginTransaction();

        try {
            $oldAssignedTo = $task->assigned_to;

            $task->update([
                'task_name'         => $request->task_name,
                'task_description'  => $request->task_description,
                'assigned_to'       => $request->assigned_to,
                'priority'          => $request->priority,
                'status'            => $request->status,
                'due_date'          => $request->due_date ? Carbon::parse($request->due_date) : null,
            ]);

            if ((int) $oldAssignedTo !== (int) $request->assigned_to) {
                $assignee = User::find($request->assigned_to);

                if ($assignee) {
                    $assignee->notify(new TaskAssignedNotification($task->fresh()));
                }
            }

            $this->writeOrderLog(
                $order->fresh(),
                auth()->user(),
                0,
                $order->teamMembers()->count(),
                'Task Updated'
            );

            DB::commit();

            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'Task updated successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Task update failed: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'task_id'  => $task->id,
            ]);

            return back()
                ->withInput()
                ->with('error', 'Task could not be updated. Please try again.');
        }
    }

    public function destroyTask(Order $order, Task $task)
    {
        abort_unless($task->order_id === $order->id, 404);

        DB::beginTransaction();

        try {
            $task->delete();

            $this->writeOrderLog(
                $order->fresh(),
                auth()->user(),
                0,
                $order->teamMembers()->count(),
                'Task Deleted'
            );

            DB::commit();

            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'Task deleted successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Task delete failed: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'task_id'  => $task->id,
            ]);

            return back()
                ->with('error', 'Task could not be deleted. Please try again.');
        }
    }

    public function destroy(Order $order)
    {
        $user = auth()->user();

        // Safety check: sirf Admin ya delete_order permission wala delete kar sake
        if (!$user->hasRole('Admin') && !$user->can('delete_order')) {
            abort(403, 'You do not have permission to delete this order.');
        }

        // Soft delete hoga because Order model me SoftDeletes use ho raha hai
        $order->delete();

        return redirect()
            ->route('orders.index')
            ->with('success', 'Order moved to trash successfully.');
    }
    private function sendOrderFileUploadedNotifications(Order $order, OrderFile $file): void
    {
        $order->loadMissing(['teamMembers', 'user']);

        $recipients = collect();

        // Order creator
        if ($order->user) {
            $recipients->push($order->user);
        }

        // Team members
        foreach ($order->teamMembers as $member) {
            $recipients->push($member);
        }

        // Same department users
        if ($order->department_id) {
            $departmentUsers = User::where('department_id', $order->department_id)->get();

            foreach ($departmentUsers as $departmentUser) {
                $recipients->push($departmentUser);
            }
        }

        $recipients = $recipients
            ->filter(fn($user) => !empty($user->email))
            ->unique('id')
            ->values();

        Log::info('Order file notification recipients', [
            'order_id' => $order->id,
            'file_id' => $file->id,
            'count' => $recipients->count(),
            'emails' => $recipients->pluck('email')->toArray(),
        ]);

        foreach ($recipients as $user) {
            $user->notify(new OrderFileUploadedNotification($order, $file));
        }
    }
    // Order Files Show page
    public function storeFile(Request $request, Order $order)
    {
        $request->validate([
            'file' => 'required|file|max:102400',
            'filename' => 'required|string|max:255',
            'file_description' => 'nullable|string|max:1000',
        ]);

        DB::beginTransaction();

        try {
            $creator = Auth::user();
            $uploadedFile = $request->file('file');

            $customName = $request->filename ?: $uploadedFile->getClientOriginalName();

            $folderId = $this->driveService->getOrCreateOrderFolder((string) $order->id);

            $driveResult = $this->driveService->uploadFile(
                $uploadedFile->getRealPath(),
                $customName,
                $uploadedFile->getMimeType(),
                $folderId
            );

            $savedFile = $order->files()->create([
                'file_name'        => $uploadedFile->getClientOriginalName(),
                'file_name_user'   => $customName,
                'uploaded_date'    => now(),
                'uploaded_user'    => $creator->id,
                'file_size'        => $uploadedFile->getSize(),
                'file_url'         => $driveResult['file_url'],
                'file_description' => $request->file_description,
            ]);

            DB::commit();

            // Same log pattern as order create
            $this->writeOrderLog(
                $order,
                $creator,
                1,
                $order->teamMembers()->count(),
                'Order File Added'
            );

            // Same email + database notification recipients as order create
            $order->loadMissing('teamMembers');
            $this->sendOrderFileUploadedNotifications($order, $savedFile);
            // $this->sendOrderNotifications($order);

            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'Order file uploaded successfully.');
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('Order file upload failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->with('error', 'Order file upload failed. ' . $e->getMessage());
        }
    }

    public function updateFile(Request $request, Order $order, OrderFile $file)
    {
        abort_if((int) $file->order_id !== (int) $order->id, 404);

        $request->validate([
            'filename' => 'required|string|max:255',
            'file_description' => 'nullable|string|max:1000',
        ]);

        $file->update([
            'file_name_user' => $request->filename,
            'file_description' => $request->file_description,
        ]);

        return redirect()
            ->route('orders.show', $order->id)
            ->with('success', 'Order file updated successfully.');
    }

    public function destroyFile(Order $order, OrderFile $file)
    {
        abort_if((int) $file->order_id !== (int) $order->id, 404);

        $file->delete();

        return redirect()
            ->route('orders.show', $order->id)
            ->with('success', 'Order file deleted successfully.');
    }

    public function storeQa(Request $request, Order $order)
    {
        $request->validate([
            'qa_description' => 'required|string|max:5000',

        ]);

        DB::beginTransaction();

        try {
            $user = Auth::user();

            $qa = $order->qas()->create([
                'user_id' => $user->id,
                'description' => $request->qa_description,
                'posted_date' => now(),
            ]);

            $order->update([
                'progress' => 0,
                'status' => 'Revision',
            ]);

            DB::commit();

            $this->sendQaNotifications($order, $qa);

            if (method_exists($this, 'writeOrderLog')) {
                $this->writeOrderLog($order, $user, 0, $order->teamMembers()->count(), 'QA Revision Added');
            }

            return redirect()
                ->route('orders.show', $order->id)
                ->with('success', 'QA details added successfully. Order moved to Revision.');
        } catch (\Throwable $e) {
            DB::rollBack();

            Log::error('QA details create failed: ' . $e->getMessage(), [
                'order_id' => $order->id,
                'trace' => $e->getTraceAsString(),
            ]);

            return back()->with('error', 'QA details could not be added. ' . $e->getMessage());
        }
    }

    private function sendQaNotifications(Order $order, OrderQa $qa): void
    {
        $order->loadMissing(['teamMembers', 'user']);

        $recipients = collect();

        if ($order->user) {
            $recipients->push($order->user);
        }

        foreach ($order->teamMembers as $member) {
            $recipients->push($member);
        }

        if ($order->department_id) {
            $departmentUsers = User::where('department_id', $order->department_id)->get();
            $recipients = $recipients->merge($departmentUsers);
        }

        $recipients = $recipients
            ->filter(fn($user) => !empty($user->id))
            ->unique('id')
            ->values();

        foreach ($recipients as $recipient) {
            $recipient->notify(new OrderQaAddedNotification($order, $qa));
        }
    }

    public function destroyQa(Order $order, OrderQa $qa)
    {
        abort_if((int) $qa->order_id !== (int) $order->id, 404);

        $qa->delete();

        return redirect()
            ->route('orders.show', $order->id)
            ->with('success', 'QA details deleted successfully.');
    }

    public function storeDepartmentAjax(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:departments,name',
        ]);

        $department = Department::create([
            'name' => $request->name,
        ]);

        return response()->json([
            'success' => true,
            'department' => $department,
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index()
    {
        return view('calendar.calendar');
    }

    public function events(Request $request)
    {
        $user = auth()->user();

        /*
         |--------------------------------------------------------------------------
         | Deadline Logic
         |--------------------------------------------------------------------------
         | Admin + Client => Order Deadline / Due Date
         | Other roles    => Writer Deadline
         */
        $canSeeOrderDueDate = $user->hasRole('Admin') || $user->hasRole('Client');

        $dateColumn = $canSeeOrderDueDate ? 'deadline' : 'writer_deadline';

        $deadlineLabel = $canSeeOrderDueDate ? 'Order Deadline' : 'Writer Deadline';

        $start = $request->query('start');
        $end   = $request->query('end');

        $ordersQuery = Order::with(['department', 'teamMembers', 'user'])
            ->whereNotNull($dateColumn);

        /*
         |--------------------------------------------------------------------------
         | Orders Visibility Logic
         |--------------------------------------------------------------------------
         */
        if ($user->hasRole('Admin')) {
            // Admin sab orders dekhega.
        } elseif ($user->hasRole('Manager') || $user->hasRole('Client')) {
            $ordersQuery->where('department_id', $user->department_id);
        } elseif ($user->hasRole('QA')) {
            $ordersQuery->whereIn('progress', [90, 100]);
        } else {
            $ordersQuery->whereHas('teamMembers', function ($q) use ($user) {
                $q->where('users.id', $user->id)
                    ->whereIn('order_team_members.status', ['pending', 'accepted']);
            });
        }

        /*
         |--------------------------------------------------------------------------
         | FullCalendar Date Range
         |--------------------------------------------------------------------------
         | FullCalendar ka end date exclusive hota hai.
         */
        if ($start && $end) {
            $ordersQuery->where($dateColumn, '>=', Carbon::parse($start)->startOfDay())
                ->where($dateColumn, '<', Carbon::parse($end)->startOfDay());
        }

        $orders = $ordersQuery->get();

        return response()->json(
            $orders->map(function ($order) use ($dateColumn, $deadlineLabel) {
                $calendarDate = $order->{$dateColumn};

                return [
                    'id'    => $order->id,
                    'title' => $order->order_id . ' - ' . $order->order_title,
                    'start' => optional($calendarDate)->format('Y-m-d'),

                    'className' => $this->getEventClass($order->status),

                    'extendedProps' => [
                        'orderId'    => $order->order_id,
                        'orderTitle' => $order->order_title,

                        'progress' => ((int) ($order->progress ?? 0)) . '%',

                        'deadlineLabel' => $deadlineLabel,
                        'deadline'      => optional($calendarDate)->format('d M Y h:i A'),

                        'department' => optional($order->department)->name ?? 'N/A',
                        'status'     => $order->status ?? 'N/A',
                        'orderUrl'   => route('orders.show', $order->id),

                        'orderdetails' => view('calendar.partials.order-details', [
                            'order'         => $order,
                            'dateColumn'    => $dateColumn,
                            'deadlineLabel' => $deadlineLabel,
                            'calendarDate'  => $calendarDate,
                        ])->render(),
                    ],
                ];
            })
        );
    }

    private function getEventClass($status): string
    {
        return match ((string) $status) {
            'Done', '100'   => 'success',
            'On Hold', '90' => 'warning',
            'Cancelled'     => 'danger',
            'Revision'      => 'info',
            'Active'        => 'info',
            default         => 'info',
        };
    }
} 

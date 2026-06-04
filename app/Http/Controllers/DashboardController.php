<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use App\Notifications\FreelancerOrderAcceptedNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class DashboardController extends Controller
{
public function index()
    {
        $user = Auth::user();

        $ordersQuery = Order::with(['department', 'teamMembers', 'user', 'files'])
            ->latest();

        /*
         * Dashboard visibility:
         * Admin / create-edit permission: all orders
         * Manager / Client: own department orders
         * Freelancer: open freelancer orders only, not rejected, not already assigned
         * Writer / QA / others: only assigned orders
         */
        if ($this->canSeeAllOrders($user)) {
            // Admin ya permission wala sab orders dekhega.
        } elseif ($user->hasAnyRole(['Manager', 'Client'])) {
            $ordersQuery->where('department_id', $user->department_id);
        } elseif ($user->hasRole('Freelancer')) {
            $ordersQuery
                ->where('open_to_freelancers', true)
                ->whereDoesntHave('teamMembers', function ($q) use ($user) {
                    $q->where('users.id', $user->id);
                })
                ->whereNotExists(function ($q) use ($user) {
                    $q->select(DB::raw(1))
                        ->from('order_freelancer_responses')
                        ->whereColumn('order_freelancer_responses.order_id', 'orders.id')
                        ->where('order_freelancer_responses.user_id', $user->id)
                        ->where('order_freelancer_responses.status', 'rejected');
                });
        } else {
            // Writer, QA, Editor ya koi bhi normal role sirf assigned orders dekhega.
            $ordersQuery->whereHas('teamMembers', function ($q) use ($user) {
                $q->where('users.id', $user->id)
                    ->whereIn('order_team_members.status', ['pending', 'accepted']);
            });
        }

        $orders = $ordersQuery->take(10)->get();

        // Stats bhi same visible query ke hisaab se calculate honge.
        $statsQuery = $this->visibleOrdersBaseQuery($user);

        $orderStats = [
            'done'      => (clone $statsQuery)->where('status', 'Done')->count(),
            'on_hold'   => (clone $statsQuery)->where('status', 'On Hold')->count(),
            'active'    => (clone $statsQuery)->where('status', 'Active')->count(),
            'cancelled' => (clone $statsQuery)->where('status', 'Cancelled')->count(),
            'revision'  => (clone $statsQuery)->where('status', 'Revision')->count(),
            'overall'   => (clone $statsQuery)->count(),
        ];

        $userStats = [
            'total'       => User::count(),
            'active'      => User::where('status', 'active')->count(),
            'ban'         => User::whereIn('status', ['inactive', 'suspend'])->count(),
            'admins'      => User::role('Admin')->count(),
            'writers'     => User::role('Writer')->count(),
            'departments' => Department::count(),
        ];

        return view('dashboard', compact('orders', 'orderStats', 'userStats'));
    }

    public function acceptFreelancerOrder(Order $order)
{
    $user = Auth::user();

    abort_unless($user->hasRole('Freelancer'), 403);

    $accepted = false;

    DB::transaction(function () use ($order, $user, &$accepted) {
        $lockedOrder = Order::where('id', $order->id)
            ->lockForUpdate()
            ->firstOrFail();

        abort_unless($lockedOrder->open_to_freelancers, 403);

        $alreadyAcceptedByFreelancer = $lockedOrder->teamMembers()
            ->wherePivot('assigned_role', 'Freelancer')
            ->wherePivot('status', 'accepted')
            ->exists();

        if ($alreadyAcceptedByFreelancer) {
            return;
        }

        DB::table('order_freelancer_responses')
            ->where('order_id', $lockedOrder->id)
            ->where('user_id', $user->id)
            ->delete();

        $lockedOrder->teamMembers()->syncWithoutDetaching([
            $user->id => [
                'assigned_role' => 'Freelancer',
                'status'        => 'accepted',
            ],
        ]);

        $lockedOrder->update([
            'open_to_freelancers' => false,
        ]);

        $accepted = true;
    });

    if (!$accepted) {
        return redirect()
            ->route('dashboard')
            ->with('error', 'This order has already been accepted by another freelancer.');
    }

    $order->refresh()->load(['teamMembers', 'user']);

    $recipients = collect();

    // Order creator ko notification
    if ($order->user) {
        $recipients->push($order->user);
    }

    // Existing team members ko notification
    foreach ($order->teamMembers as $member) {
        if ($member->id !== $user->id) {
            $recipients->push($member);
        }
    }

    $recipients = $recipients
        ->unique('id')
        ->values();

    if ($recipients->isNotEmpty()) {
        Notification::send(
            $recipients,
            new FreelancerOrderAcceptedNotification($order, $user)
        );
    }

    return redirect()
        ->route('dashboard')
        ->with('success', 'Order accepted successfully.');
}


    public function rejectFreelancerOrder(Order $order)
    {
        $user = Auth::user();

        abort_unless($user->hasRole('Freelancer'), 403);

        abort_unless($order->open_to_freelancers, 403);

        // Agar already assigned hai to reject na kare.
        $alreadyAssigned = $order->teamMembers()
            ->where('users.id', $user->id)
            ->exists();

        if ($alreadyAssigned) {
            return redirect()
                ->route('dashboard')
                ->with('error', 'You are already assigned to this order.');
        }

        DB::table('order_freelancer_responses')->updateOrInsert(
            [
                'order_id' => $order->id,
                'user_id'  => $user->id,
            ],
            [
                'status'     => 'rejected',
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );

        return redirect()
            ->route('dashboard')
            ->with('success', 'Order rejected successfully.');
    }

    private function visibleOrdersBaseQuery($user)
    {
        $query = Order::query();

        if ($this->canSeeAllOrders($user)) {
            return $query;
        }

        if ($user->hasAnyRole(['Manager', 'Client'])) {
            return $query->where('department_id', $user->department_id);
        }

        if ($user->hasRole('Freelancer')) {
            return $query
                ->where('open_to_freelancers', true)
                ->whereDoesntHave('teamMembers', function ($q) use ($user) {
                    $q->where('users.id', $user->id);
                })
                ->whereNotExists(function ($q) use ($user) {
                    $q->select(DB::raw(1))
                        ->from('order_freelancer_responses')
                        ->whereColumn('order_freelancer_responses.order_id', 'orders.id')
                        ->where('order_freelancer_responses.user_id', $user->id)
                        ->where('order_freelancer_responses.status', 'rejected');
                });
        }

        return $query->whereHas('teamMembers', function ($q) use ($user) {
            $q->where('users.id', $user->id)
                ->whereIn('order_team_members.status', ['pending', 'accepted']);
        });
    }

    private function canSeeAllOrders($user): bool
    {
        return $user->hasRole('Admin')
            || $user->can('orders.create')
            || $user->can('orders.edit')
            || $user->can('create orders')
            || $user->can('edit orders');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderStatusController extends Controller
{
    public function update(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:accepted,preparing,ready,served,completed'],
        ]);

        DB::transaction(function () use ($order, $validated) {
            $user = $this->user();
            $lockedOrder = Order::query()
                ->whereIn('branch_id', $user->accessibleBranchIds())
                ->lockForUpdate()
                ->findOrFail($order->getKey());

            if ($lockedOrder->nextStatus() !== $validated['status']) {
                throw ValidationException::withMessages([
                    'status' => 'This order can no longer move to that status.',
                ]);
            }

            $timestamps = [
                'accepted' => 'accepted_at',
                'preparing' => 'preparing_at',
                'ready' => 'ready_at',
                'served' => 'served_at',
                'completed' => 'completed_at',
            ];
            $lockedOrder->update([
                'status' => $validated['status'],
                $timestamps[$validated['status']] => now(),
            ]);
            $itemStatus = match ($validated['status']) {
                'accepted' => 'pending',
                'completed' => 'served',
                default => $validated['status'],
            };
            $lockedOrder->items()->update(['status' => $itemStatus]);

            if ($validated['status'] === Order::STATUS_COMPLETED) {
                $hasActiveOrders = Order::query()
                    ->where('table_session_id', $lockedOrder->table_session_id)
                    ->whereNotIn('status', [Order::STATUS_COMPLETED, Order::STATUS_CANCELLED])
                    ->exists();
                $hasUnpaidBills = DB::table('bills')
                    ->where('table_session_id', $lockedOrder->table_session_id)
                    ->whereNotIn('status', ['paid', 'void'])
                    ->exists();

                if (! $hasActiveOrders && ! $hasUnpaidBills) {
                    DB::table('table_sessions')
                        ->where('id', $lockedOrder->table_session_id)
                        ->update(['status' => 'closed', 'closed_at' => now(), 'updated_at' => now()]);
                    DB::table('dining_tables')
                        ->where('id', $lockedOrder->dining_table_id)
                        ->update(['status' => 'available', 'updated_at' => now()]);
                }
            }
        });

        return back()->with('status', 'Order status updated.');
    }

    private function user(): \App\Models\User
    {
        $user = request()->user();
        abort_unless($user instanceof \App\Models\User, 403);

        return $user;
    }
}

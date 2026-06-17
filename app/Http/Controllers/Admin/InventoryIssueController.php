<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryIssue;
use App\Models\WarehouseStock;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InventoryIssueController extends Controller
{
    public function index()
    {
        $issues = InventoryIssue::with(['order.user', 'product', 'warehouse', 'reporter'])
            ->latest()
            ->paginate(15);

                

        return view('admin.inventory-issues.index', compact('issues'));
    }

    public function show(InventoryIssue $issue)
    {
        $issue->load(['order.items.product', 'order.user', 'product', 'warehouse', 'reporter']);

        return view('admin.inventory-issues.show', compact('issue'));
    }

    public function update(Request $request, InventoryIssue $issue)
    {
        $validated = $request->validate([
            'status' => 'required|in:open,in_progress,resolved,cancelled',
            'comment' => 'nullable|string|max:500',
        ]);

        $issue->update($validated);

        return back()->with('success', 'Статус инцидента обновлен');
    }

    public function resolve(InventoryIssue $issue)
{
    $order = $issue->order;
    $warehouse = $issue->warehouse; // Берем склад из инцидента

    DB::transaction(function () use ($issue, $order, $warehouse) {
        // 1. Закрываем тикет
        $issue->update(['status' => 'resolved']);

        // 2. ВОССТАНАВЛИВАЕМ РЕЗЕРВ (Самое важное!)
        foreach ($order->items as $item) {
            $stock = WarehouseStock::where('warehouse_id', $warehouse->id)
                ->where('product_id', $item->product_id)
                ->first();
            
            if ($stock) {
                $stock->increment('reserved', $item->quantity);
            }
        }

        // 3. Возвращаем заказ в очередь
        $order->update(['status' => 'pending']);

        // 4. Сбрасываем доставку
        if ($order->delivery) {
            $order->delivery->update([
                'status' => 'pending',
                'notes' => ($order->delivery->notes ?? '') . " | Исправлено менеджером. На повторную сборку."
            ]);
        }
    });

    return back()->with('success', 'Инцидент решен, резервы восстановлены, заказ снова у кладовщика.');
}
public function removeItem(InventoryIssue $issue, $itemId)
{
    $item = $issue->order->items()->findOrFail($itemId);

    DB::transaction(function () use ($issue, $item) {
        // 1. Уменьшаем общую сумму заказа
        $issue->order->decrement('total_amount', $item->quantity * $item->price);

        // 2. Удаляем сам товар
        $item->delete();

        // 3. Если в заказе больше не осталось товаров, можно либо отменить заказ, 
        // либо оставить как есть. Оставим пока так.
    });

    return back()->with('success', 'Товар удален из заказа, сумма пересчитана.');
}

    // 1. Метод изменения количества
public function updateItemQuantity(Request $request, InventoryIssue $issue, $itemId)
{
 
    $request->validate(['quantity' => 'required|integer|min:1']);
    $item = $issue->order->items()->findOrFail($itemId);
    $newQty = $request->quantity;

    if (in_array($issue->status, ['resolved', 'cancelled'])) {
        return back()->with('error', 'Этот инцидент уже закрыт. Редактирование запрещено.');
    }

    if ($newQty >= $item->quantity) {
        return back()->with('error', 'Новое количество должно быть меньше текущего (иначе в чем смысл?)');
    }

    DB::transaction(function () use ($issue, $item, $newQty) {
        $diff = $item->quantity - $newQty; // Сколько штук вычитаем
        $amountToSubtract = $diff * $item->price;

        // Обновляем количество в айтеме
        $item->update(['quantity' => $newQty]);

        // Уменьшаем общую сумму заказа
        $issue->order->decrement('total_amount', $amountToSubtract);
    });

    return back()->with('success', "Количество товара изменено на {$newQty}. Сумма заказа пересчитана.");
}

public function cancel(InventoryIssue $issue)
{
    DB::transaction(function () use ($issue) {
        // Ставим статус инцидента
        $issue->update(['status' => 'cancelled']);
        
        // Ставим заказу статус 'cancelled', так как юзер отказался или товара нет
        $issue->order->update(['status' => 'cancelled']);
    });

    return redirect()->route('admin.inventory-issues.index')->with('secondary', 'Инцидент и заказ отменены.');
}

    public function destroy(InventoryIssue $issue)
    {
        $issueId = $issue->id;
        $issue->delete();

        return back()->with('success', 'Инцидент #' . $issueId . ' удален');
    }
    
}
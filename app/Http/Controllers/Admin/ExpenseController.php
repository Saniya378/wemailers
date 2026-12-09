<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreExpenseRequest;
use App\Models\AuditLog;
use App\Models\Expense;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $category = (string) $request->query('category', '');
        $search = trim((string) $request->query('search', ''));

        $expenses = Expense::query()
            ->with('recorder')
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->latest('expense_date')
            ->paginate(15)
            ->withQueryString();

        return view('admin.expenses.index', [
            'expenses' => $expenses,
            'categories' => ['Software & Tools', 'Advertising', 'Payroll', 'Contractors', 'Operations', 'Other'],
            'filters' => ['category' => $category, 'search' => $search],
        ]);
    }

    public function store(StoreExpenseRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['recorded_by'] = $request->user()?->id;

        $expense = Expense::query()->create($data);
        AuditLog::record('expense.created', $expense, ['amount' => $expense->amount]);

        return redirect()
            ->route('admin.expenses.index')
            ->with('admin_success', 'Expense recorded.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        AuditLog::record('expense.deleted', $expense, ['title' => $expense->title]);
        $expense->delete();

        return redirect()
            ->route('admin.expenses.index')
            ->with('admin_success', 'Expense removed.');
    }
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use Illuminate\Http\Request;

class BankAccountController extends Controller
{
    /**
     * Display a listing of bank accounts or return DataTable JSON.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = BankAccount::query();

            // Global search
            if ($search = $request->input('search.value')) {
                $query->where(function ($q) use ($search) {
                    $q->where('bank_name', 'like', "%{$search}%")
                      ->orWhere('account_number', 'like', "%{$search}%")
                      ->orWhere('account_name', 'like', "%{$search}%");
                });
            }

            $total = $query->count();

            // Ordering
            $columns = ['id', 'bank_name', 'account_number', 'account_name', 'is_active'];
            $orderColumn = $columns[$request->input('order.0.column', 0)] ?? 'id';
            $orderDir    = $request->input('order.0.dir', 'asc');
            $query->orderBy($orderColumn, $orderDir);

            // Pagination
            $start  = $request->input('start', 0);
            $length = $request->input('length', 10);
            $accounts  = $query->offset($start)->limit($length)->get();

            $data = $accounts->map(function ($account) {
                $statusBadge = $account->is_active
                    ? '<span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i>Aktif</span>'
                    : '<span class="badge badge-secondary"><i class="fas fa-times-circle mr-1"></i>Nonaktif</span>';

                return [
                    'id'             => $account->id,
                    'bank_name'      => htmlspecialchars($account->bank_name),
                    'account_number' => htmlspecialchars($account->account_number),
                    'account_name'   => htmlspecialchars($account->account_name),
                    'status'         => $statusBadge,
                    'actions'        => $account->id,
                ];
            });

            return response()->json([
                'draw'            => intval($request->input('draw')),
                'recordsTotal'    => $total,
                'recordsFiltered' => $total,
                'data'            => $data,
            ]);
        }

        return view('admin.bank_accounts.index');
    }

    /**
     * Store a newly created bank account.
     */
    public function store(Request $request)
    {
        $request->validate([
            'bank_name'      => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:255'],
            'account_name'   => ['required', 'string', 'max:255'],
            'is_active'      => ['nullable'],
        ]);

        $bankAccount = BankAccount::create([
            'bank_name'      => $request->bank_name,
            'account_number' => $request->account_number,
            'account_name'   => $request->account_name,
            'is_active'      => $request->has('is_active'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Rekening bank berhasil ditambahkan.',
            'bank_account' => $bankAccount,
        ]);
    }

    /**
     * Display the specified bank account.
     */
    public function show(BankAccount $bankAccount)
    {
        return response()->json([
            'id'             => $bankAccount->id,
            'bank_name'      => $bankAccount->bank_name,
            'account_number' => $bankAccount->account_number,
            'account_name'   => $bankAccount->account_name,
            'is_active'      => $bankAccount->is_active,
        ]);
    }

    /**
     * Update the specified bank account.
     */
    public function update(Request $request, BankAccount $bankAccount)
    {
        $request->validate([
            'bank_name'      => ['required', 'string', 'max:255'],
            'account_number' => ['required', 'string', 'max:255'],
            'account_name'   => ['required', 'string', 'max:255'],
            'is_active'      => ['nullable'],
        ]);

        $bankAccount->update([
            'bank_name'      => $request->bank_name,
            'account_number' => $request->account_number,
            'account_name'   => $request->account_name,
            'is_active'      => $request->has('is_active'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Rekening bank berhasil diperbarui.',
        ]);
    }

    /**
     * Remove the specified bank account.
     */
    public function destroy(BankAccount $bankAccount)
    {
        // Nullify reference on invoices table is handled automatically by nullOnDelete constraint
        $bankAccount->delete();

        return response()->json([
            'success' => true,
            'message' => 'Rekening bank berhasil dihapus.',
        ]);
    }
}

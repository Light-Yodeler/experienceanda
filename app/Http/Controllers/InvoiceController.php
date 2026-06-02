<?php

namespace App\Http\Controllers;

use App\Models\Guest;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class InvoiceController extends Controller
{
    /**
     * Display a listing of invoices or return DataTable JSON.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Invoice::with('guest', 'creator');

            // Filter by Invoice Type
            if ($type = $request->input('invoice_type')) {
                if ($type !== 'all') {
                    $query->where('invoice_type', $type);
                }
            }

            // Filter by Payment Status
            if ($status = $request->input('payment_status')) {
                if ($status !== 'all') {
                    $query->where('payment_status', $status);
                }
            }

            // Global Search
            if ($search = $request->input('search.value')) {
                $query->where(function ($q) use ($search) {
                    $q->where('invoice_number', 'like', "%{$search}%")
                      ->orWhere('payment_method', 'like', "%{$search}%")
                      ->orWhereHas('guest', function ($gQ) use ($search) {
                          $gQ->where('name', 'like', "%{$search}%")
                             ->orWhere('room_number', 'like', "%{$search}%");
                      });
                });
            }

            $total = $query->count();

            // Ordering
            $columns = [
                0 => 'invoice_number',
                1 => 'invoice_type',
                2 => 'guest_id',
                3 => 'invoice_date',
                4 => 'total_amount',
                5 => 'payment_status',
                6 => 'payment_method',
                7 => 'id'
            ];
            $orderIndex = $request->input('order.0.column', 0);
            $orderColumn = $columns[$orderIndex] ?? 'id';
            $orderDir = $request->input('order.0.dir', 'desc');
            $query->orderBy($orderColumn, $orderDir);

            // Pagination
            $start = $request->input('start', 0);
            $length = $request->input('length', 10);
            $invoices = $query->offset($start)->limit($length)->get();

            $data = $invoices->map(function ($invoice) {
                // Tipe Badge
                $typeBadge = $invoice->invoice_type === 'room'
                    ? '<span class="badge badge-purple" style="background-color: #6f42c1; color: white;"><i class="fas fa-hotel mr-1"></i>Kamar</span>'
                    : '<span class="badge badge-orange" style="background-color: #fd7e14; color: white;"><i class="fas fa-utensils mr-1"></i>Restoran</span>';

                // Status Badge
                $statusBadge = $invoice->payment_status === 'paid'
                    ? '<span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i>Lunas</span>'
                    : '<span class="badge badge-danger"><i class="fas fa-times-circle mr-1"></i>Belum Lunas</span>';

                // Guest name
                $guestName = $invoice->guest 
                    ? htmlspecialchars($invoice->guest->name) . ' <small class="text-muted">(Room: ' . htmlspecialchars($invoice->guest->room_number) . ')</small>' 
                    : '<span class="text-muted">Pelanggan Luar (Resto)</span>';

                $formattedTotal = 'Rp ' . number_format($invoice->total_amount, 0, ',', '.');
                $creatorName = $invoice->creator ? htmlspecialchars($invoice->creator->name) : 'System';

                return [
                    'id' => $invoice->id,
                    'invoice_number' => '<strong>' . htmlspecialchars($invoice->invoice_number) . '</strong>',
                    'invoice_type' => $typeBadge,
                    'guest' => $guestName,
                    'invoice_date' => $invoice->invoice_date->format('d M Y'),
                    'total_amount' => $formattedTotal,
                    'payment_status' => $statusBadge,
                    'payment_method' => $invoice->payment_method ? ucfirst(htmlspecialchars($invoice->payment_method)) : '<span class="text-muted">-</span>',
                    'actions' => [
                        'id' => $invoice->id,
                        'payment_status' => $invoice->payment_status,
                    ],
                ];
            });

            return response()->json([
                'draw' => intval($request->input('draw')),
                'recordsTotal' => $total,
                'recordsFiltered' => $total,
                'data' => $data,
            ]);
        }

        return view('invoices.index');
    }

    /**
     * Show the form for creating a new invoice.
     */
    public function create(Request $request)
    {
        $type = $request->input('type', 'room');
        if (!in_array($type, ['room', 'restaurant'])) {
            $type = 'room';
        }

        // Get guests for selection (e.g. active or checked-out recently)
        $guests = Guest::orderBy('name', 'asc')->get();
        $selectedGuest = null;

        if ($guestId = $request->input('guest_id')) {
            $selectedGuest = Guest::with('rooms')->find($guestId);
        }

        // Generate temporary invoice number
        $invoiceNumber = Invoice::generateInvoiceNumber($type);
        $bankAccounts = \App\Models\BankAccount::where('is_active', true)->orderBy('bank_name', 'asc')->get();

        return view('invoices.create', compact('type', 'guests', 'selectedGuest', 'invoiceNumber', 'bankAccounts'));
    }

    /**
     * AJAX helper to get guest billing details.
     */
    public function getGuestBillingDetails(Guest $guest)
    {
        // Calculate nights dynamically
        $inDate = Carbon::parse($guest->check_in_date);
        $outDate = Carbon::parse($guest->check_out_date);
        $nights = $inDate->diffInDays($outDate, true);
        $nights = max(1, $nights);

        $roomCount = $guest->rooms->count();
        $rate = $guest->rate;
        $roomTotal = $nights * $rate * $roomCount;

        return response()->json([
            'success' => true,
            'guest_id' => $guest->id,
            'name' => $guest->name,
            'nationality' => $guest->nationality,
            'check_in_date' => $guest->check_in_date->format('Y-m-d'),
            'check_out_date' => $guest->check_out_date->format('Y-m-d'),
            'total_nights' => $nights,
            'rate' => $rate,
            'room_number' => $guest->room_number,
            'room_count' => $roomCount,
            'room_total' => $roomTotal,
        ]);
    }

    /**
     * Store a newly created invoice in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'invoice_type' => 'required|in:room,restaurant',
            'invoice_date' => 'required|date',
            'guest_id' => 'required_if:invoice_type,room|nullable|exists:guests,id',
            'customer_name' => 'nullable|string|max:255',
            'subtotal' => 'required|numeric|min:0',
            'discount_amount' => 'required|numeric|min:0',
            'tax_percent' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'service_percent' => 'nullable|numeric|min:0',
            'service_charge_amount' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'down_payment' => 'required|numeric|min:0',
            'payment_status' => 'required|in:paid,unpaid',
            'payment_method' => 'nullable|string',
            'bank_account_id' => 'nullable|exists:bank_accounts,id',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_type' => 'required|in:room,restaurant,other',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.total_price' => 'required|numeric|min:0',
        ]);

        $invoiceType = $request->invoice_type;

        try {
            DB::beginTransaction();

            // Check if guest already has a room invoice (only for room type)
            if ($invoiceType === 'room' && $request->guest_id) {
                $exists = Invoice::where('invoice_type', 'room')
                    ->where('guest_id', $request->guest_id)
                    ->exists();

                if ($exists) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Tamu ini sudah memiliki Invoice Kamar sebelumnya. Silakan edit invoice yang sudah ada.'
                    ], 422);
                }
            }

            // Regenerate the final invoice number in transaction to prevent duplicates
            $invoiceNumber = Invoice::generateInvoiceNumber($invoiceType);

            $invoice = Invoice::create([
                'invoice_type' => $invoiceType,
                'invoice_number' => $invoiceNumber,
                'guest_id' => $request->guest_id,
                'customer_name' => $request->customer_name,
                'invoice_date' => $request->invoice_date,
                'subtotal' => $request->subtotal,
                'discount_amount' => $request->discount_amount,
                'tax_percent' => $request->input('tax_percent', 0) ?? 0,
                'tax_amount' => $request->input('tax_amount', 0) ?? 0,
                'service_percent' => $request->input('service_percent', 0) ?? 0,
                'service_charge_amount' => $request->input('service_charge_amount', 0) ?? 0,
                'total_amount' => $request->total_amount,
                'down_payment' => $request->down_payment,
                'payment_status' => $request->payment_status,
                'payment_method' => $request->payment_status === 'paid' ? $request->payment_method : null,
                'bank_account_id' => $request->bank_account_id,
                'notes' => $request->notes,
                'created_by' => Auth::id(),
            ]);

            // Save items
            foreach ($request->items as $item) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item_type' => $item['item_type'],
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['total_price'],
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Invoice berhasil dibuat.',
                'redirect_url' => route('invoices.show', $invoice->id)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan invoice: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified invoice.
     */
    public function show(Invoice $invoice)
    {
        $invoice->load('guest', 'creator', 'items');
        return view('invoices.show', compact('invoice'));
    }

    /**
     * Show the printable invoice without header/sidebar layouts.
     */
    public function print(Invoice $invoice, Request $request)
    {
        $invoice->load('guest', 'creator', 'items');
        $printType = $request->query('print_type', 'full');
        return view('invoices.print', compact('invoice', 'printType'));
    }

    /**
     * Show the form for editing the specified invoice.
     */
    public function edit(Invoice $invoice)
    {
        if (!auth()->user()->hasRole('admin') && !auth()->user()->can('edit-invoices')) {
            abort(403, 'Anda tidak berwenang mengedit invoice.');
        }

        $invoice->load('guest', 'items');
        $guests = Guest::orderBy('name', 'asc')->get();
        $bankAccounts = \App\Models\BankAccount::where('is_active', true)->orderBy('bank_name', 'asc')->get();

        return view('invoices.edit', compact('invoice', 'guests', 'bankAccounts'));
    }

    /**
     * Update the specified invoice in storage.
     */
    public function update(Request $request, Invoice $invoice)
    {
        if (!auth()->user()->hasRole('admin') && !auth()->user()->can('edit-invoices')) {
            return response()->json([
                'success' => false,
                'message' => 'Anda tidak memiliki wewenang untuk mengedit invoice.'
            ], 403);
        }

        $request->validate([
            'invoice_date' => 'required|date',
            'customer_name' => 'nullable|string|max:255',
            'subtotal' => 'required|numeric|min:0',
            'discount_amount' => 'required|numeric|min:0',
            'tax_percent' => 'nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'service_percent' => 'nullable|numeric|min:0',
            'service_charge_amount' => 'nullable|numeric|min:0',
            'total_amount' => 'required|numeric|min:0',
            'down_payment' => 'required|numeric|min:0',
            'payment_status' => 'required|in:paid,unpaid',
            'payment_method' => 'nullable|string',
            'bank_account_id' => 'nullable|exists:bank_accounts,id',
            'notes' => 'nullable|string',
            'items' => 'required|array|min:1',
            'items.*.item_type' => 'required|in:room,restaurant,other',
            'items.*.description' => 'required|string',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.total_price' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $invoice->update([
                'invoice_date' => $request->invoice_date,
                'customer_name' => $request->customer_name,
                'subtotal' => $request->subtotal,
                'discount_amount' => $request->discount_amount,
                'tax_percent' => $request->input('tax_percent', 0) ?? 0,
                'tax_amount' => $request->input('tax_amount', 0) ?? 0,
                'service_percent' => $request->input('service_percent', 0) ?? 0,
                'service_charge_amount' => $request->input('service_charge_amount', 0) ?? 0,
                'total_amount' => $request->total_amount,
                'down_payment' => $request->down_payment,
                'payment_status' => $request->payment_status,
                'payment_method' => $request->payment_status === 'paid' ? $request->payment_method : null,
                'bank_account_id' => $request->bank_account_id,
                'notes' => $request->notes,
            ]);

            // Re-sync invoice items (Delete old ones and write new ones)
            $invoice->items()->delete();

            foreach ($request->items as $item) {
                InvoiceItem::create([
                    'invoice_id' => $invoice->id,
                    'item_type' => $item['item_type'],
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'total_price' => $item['total_price'],
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Invoice berhasil diperbarui.',
                'redirect_url' => route('invoices.show', $invoice->id)
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui invoice: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified invoice from storage.
     */
    public function destroy(Invoice $invoice)
    {
        if (!auth()->user()->hasRole('admin') && !auth()->user()->can('delete-invoices')) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya administrator yang dapat menghapus invoice.'
            ], 403);
        }

        try {
            // Delete cascading is handled by migration foreign key constraints
            $invoice->delete();

            return response()->json([
                'success' => true,
                'message' => 'Invoice berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus invoice: ' . $e->getMessage()
            ], 500);
        }
    }
}

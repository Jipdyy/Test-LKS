<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $products = Product::orderBy('sku')->paginate(5);

        $transactions = Transaction::with('product')
                ->where('user_id', $request->user()->id)
                ->latest()
                ->get();

        return view('transactions.index', compact('products', 'transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $products = Product::orderBy('sku')->get();
        
        $selectedProduct = $request->filled('product_id')
            ? Product::find($request->integer('product_id'))
            : null;

        return view('transactions.buy', compact('products', 'selectedProduct'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'qty' => ['required', 'integer', 'min:1'], 
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $qty = (int) $validated['qty'];

        if ($product->expired && Carbon::parse($product->expired)->isPast()){
            return back()
            ->withInput()
            ->withErrors([
                'qty' => "Barang {$product->name} sudah kadaluarsa (expired: " . Carbon::parse($product->expired)->format('Y-m-d') . ") dan tidak dapat dibeli.",
            ]);
        }

        if ($product->stock < $qty){
            return back()
                ->withInput()
                ->withErrors(['qty' => 'Stok tidak mencukupi. Sisa stok: ' . $product->stock]);
        }

        $totalPrice = $product->selling * $qty;

        Transaction::create([
            'user_id' => $request->user()->id,
            'product_id' => $product->id,
            'qty' => $qty,
            'total_price' => $totalPrice,
        ]);

        $product->update([
            'stock' => $product->stock - $qty,
        ]);

        return redirect()->route('transactions.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        $products = Product::orderBy('name')->get();

        return view('transactions.edit', compact('transaction', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'qty' => ['required', 'integer', 'min:1'], 
        ]);

        $newProduct = Product::findOrFail($validated['product_id']);
        $newQty = (int) $validated['qty'];
        $oldProduct = Product::find($transaction->product_id);

        if ($oldProduct) {
            $oldProduct->update([
                'stock' => $oldProduct->stock + $transaction->qty,
            ]);
            if ($oldProduct->id === $newProduct->id) {
                $newProduct->refresh();
            }
        }

        if ($newProduct->stock < $newQty) {
            if ($oldProduct) {
                $oldProduct->update([
                    'stock' => $oldProduct->stock - $transaction->qty,
                ]);
            }

            return back()
                ->withInput()
                ->withErrors(['qty' => 'Stok tidak mencukupi. Sisa stok: ' . $newProduct->stock]);
        }

        $totalPrice = $newProduct->price * $newQty;

        $transaction->update([
            'user_id' => $request->user()->id,
            'product_id' => $newProduct->id,
            'qty' => $newQty,
            'total_price' => $totalPrice,
        ]);

        $newProduct->update([
            'stock' => $newProduct->stock - $newQty,
        ]);

        return redirect()->route('transactions.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        $product = Product::find($transaction->product_id);
        if ($product) {
            $product->update([
                'stock' => $product->stock + $transaction->qty,
            ]);
        }

        $transaction->delete();
        return redirect()->route('transactions.index');
    }
}

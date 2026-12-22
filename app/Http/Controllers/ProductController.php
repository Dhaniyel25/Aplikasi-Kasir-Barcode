<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = $this->filtered($request)->with('category')->paginate(20)->withQueryString();

        return view('products.index', compact('products'));
    }

    /** Pencarian cepat (nama atau barcode) untuk halaman Stok Masuk */
    public function search(Request $request)
    {
        $s = trim((string) $request->q);

        if ($s === '') {
            return response()->json([]);
        }

        return Product::where('barcode', $s)
            ->orWhere('name', 'like', "%$s%")
            ->orderBy('name')
            ->limit(8)
            ->get(['id', 'barcode', 'name', 'stock', 'cost', 'price']);
    }

    public function exportCsv(Request $request)
    {
        $products = $this->filtered($request)->get();

        return response()->streamDownload(function () use ($products) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Barcode', 'Nama', 'Harga Modal', 'Harga Jual', 'Stok'], ';');
            foreach ($products as $p) {
                fputcsv($out, [$p->barcode, $p->name, $p->cost, $p->price, $p->stock], ';');
            }
            fclose($out);
        }, 'produk-' . now()->format('Ymd-His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function printList(Request $request)
    {
        $products = $this->filtered($request)->get();

        return view('products.print', compact('products'));
    }

    public function create()
    {
        return view('products.form', [
            'product' => new Product(['min_stock' => 5]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $product = Product::create($this->validated($request));

        if ((int) $product->stock > 0) {
            StockMovement::log($product, 'initial', (int) $product->stock, null, 'Stok awal');
        }

        return redirect()->route('produk.index')->with('success', 'Produk disimpan.');
    }

    public function edit(Product $product)
    {
        return view('products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $old = (int) $product->stock;
        $oldPrice = (int) $product->price;
        $oldCost = (int) $product->cost;
        $product->update($this->validated($request, $product));

        if ((int) $product->stock !== $old) {
            StockMovement::log($product, 'adjust', (int) $product->stock - $old, null, 'Koreksi manual');
        }
        if ((int) $product->price !== $oldPrice || (int) $product->cost !== $oldCost) {
            ActivityLog::record('produk', "Ubah harga {$product->name}: jual Rp{$oldPrice} menjadi Rp{$product->price}, modal Rp{$oldCost} menjadi Rp{$product->cost}");
        }

        return redirect()->route('produk.index')->with('success', 'Produk diperbarui.');
    }

    public function destroy(Product $product)
    {
        $name = $product->name;

        try {
            $product->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Produk sudah punya riwayat penjualan atau belanja, tidak bisa dihapus. Ubah stoknya jadi 0 saja.');
        }

        ActivityLog::record('produk', "Menghapus produk {$name}");

        return back()->with('success', 'Produk dihapus.');
    }

    private function filtered(Request $request)
    {
        return Product::query()
            ->when($request->q, fn ($q, $s) => $q->where(
                fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('barcode', 'like', "%$s%")
            ))
            ->when($request->category, fn ($q, $c) => $q->where('category_id', $c))
            ->orderBy('name');
    }

    private function validated(Request $request, ?Product $product = null): array
    {
        return $request->validate([
            'barcode' => ['required', 'string', 'max:50', Rule::unique('products', 'barcode')->ignore($product?->id)],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'cost' => ['required', 'integer', 'min:0'],
            'price' => ['required', 'integer', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'min_stock' => ['required', 'integer', 'min:0'],
        ]);
    }
}

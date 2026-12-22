<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductImportController extends Controller
{
    public function form()
    {
        return view('products.import');
    }

    public function template()
    {
        return response()->streamDownload(function () {
            $o = fopen('php://output', 'w');
            fwrite($o, "\xEF\xBB\xBF");
            fputcsv($o, ['barcode', 'nama', 'modal', 'harga_jual', 'stok'], ';');
            fputcsv($o, ['8999999000011', 'Contoh Mie Instan', 2800, 3500, 40], ';');
            fputcsv($o, ['8999999000028', 'Contoh Teh Botol', 3200, 4000, 24], ';');
            fclose($o);
        }, 'template-produk.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:5120',
            'mode' => 'required|in:replace,add,skip',
        ]);

        $ext = strtolower($request->file('file')->getClientOriginalExtension());
        if (! in_array($ext, ['csv', 'txt'])) {
            return back()->with('error', 'File harus CSV. Di Excel: File > Save As > CSV (Comma/Semicolon delimited).');
        }

        $raw = (string) file_get_contents($request->file('file')->getRealPath());
        $raw = preg_replace('/^\xEF\xBB\xBF/', '', $raw);
        if (! mb_check_encoding($raw, 'UTF-8')) {
            $raw = mb_convert_encoding($raw, 'UTF-8', 'Windows-1252');
        }

        $lines = preg_split('/\r\n|\n|\r/', trim($raw));
        if (count($lines) < 2) {
            return back()->with('error', 'File kosong atau hanya berisi judul kolom.');
        }

        $delim = substr_count($lines[0], ';') >= substr_count($lines[0], ',') ? ';' : ',';
        $head = array_map(
            fn ($h) => strtolower(preg_replace('/\s+/', '_', trim($h))),
            str_getcsv(array_shift($lines), $delim)
        );

        $aliases = [
            'barcode' => ['barcode', 'kode', 'kode_barang'],
            'name' => ['nama', 'nama_barang', 'name'],
            'cost' => ['modal', 'harga_modal', 'cost'],
            'price' => ['harga_jual', 'harga', 'price'],
            'stock' => ['stok', 'stock'],
        ];
        $idx = [];
        foreach ($aliases as $key => $names) {
            foreach ($names as $n) {
                $i = array_search($n, $head, true);
                if ($i !== false) {
                    $idx[$key] = $i;
                    break;
                }
            }
        }
        foreach (['barcode' => 'barcode', 'name' => 'nama', 'price' => 'harga_jual'] as $k => $label) {
            if (! isset($idx[$k])) {
                return back()->with('error', "Kolom '$label' tidak ditemukan di baris pertama. Gunakan template.");
            }
        }

        $mode = $request->mode;
        $created = $updated = 0;
        $errors = [];

        DB::transaction(function () use ($lines, $delim, $idx, $mode, &$created, &$updated, &$errors) {
            foreach ($lines as $n => $line) {
                if (trim($line) === '') {
                    continue;
                }
                $row = str_getcsv($line, $delim);
                $no = $n + 2;
                $get = fn ($k) => isset($idx[$k]) ? trim((string) ($row[$idx[$k]] ?? '')) : '';

                $barcode = $get('barcode');
                $name = $get('name');

                if ($barcode === '' || $name === '') {
                    $errors[] = "Baris $no: barcode atau nama kosong.";
                    continue;
                }
                if (preg_match('/e\+/i', $barcode)) {
                    $errors[] = "Baris $no: barcode '$barcode' rusak oleh Excel (notasi ilmiah). Format kolom barcode sebagai Text.";
                    continue;
                }

                $cost = $this->num($get('cost'));
                $price = $this->num($get('price'));
                $hasStock = isset($idx['stock']) && $get('stock') !== '';
                $stock = $this->num($get('stock'));

                $p = Product::where('barcode', $barcode)->first();

                if (! $p) {
                    $p = Product::create([
                        'barcode' => $barcode, 'name' => mb_substr($name, 0, 255),
                        'cost' => $cost, 'price' => $price, 'stock' => $hasStock ? $stock : 0,
                    ]);
                    if ((int) $p->stock > 0) {
                        StockMovement::log($p, 'initial', (int) $p->stock, null, 'Import');
                    }
                    $created++;
                    continue;
                }

                $old = (int) $p->stock;
                $new = $old;
                if ($hasStock && $mode === 'replace') {
                    $new = $stock;
                } elseif ($hasStock && $mode === 'add') {
                    $new = $old + $stock;
                }

                $p->update(['name' => mb_substr($name, 0, 255), 'cost' => $cost, 'price' => $price, 'stock' => $new]);

                if ($new !== $old) {
                    StockMovement::log($p, 'adjust', $new - $old, null, 'Import (' . ($mode === 'add' ? 'tambah' : 'ganti') . ')');
                }
                $updated++;
            }
        });

        $msg = "Import selesai: $created produk baru, $updated produk diperbarui";
        if ($errors) {
            $msg .= ', ' . count($errors) . ' baris dilewati';
        }

        return redirect()->route('produk.import')
            ->with('success', $msg . '.')
            ->with('import_errors', array_slice($errors, 0, 30));
    }

    private function num(string $v): int
    {
        $v = preg_replace('/[.,]\d{1,2}$/', '', trim($v));

        return (int) preg_replace('/\D/', '', $v);
    }
}

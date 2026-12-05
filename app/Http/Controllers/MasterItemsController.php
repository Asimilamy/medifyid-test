<?php

namespace App\Http\Controllers;

use App\Exports\MasterItemsExport;
use App\Http\Requests\MasterItemFilterRequest;
use App\Http\Requests\MasterItemRequest;
use App\Models\Category;
use App\Models\MasterItem;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Throwable;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    public function search(MasterItemFilterRequest $request)
    {
        $query = MasterItem::filter($request->validated())
            ->select('id', 'kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier');

        return $this->dataTable(
            $request,
            $query,
            MasterItem::count(),
            ['kode', 'nama', 'jenis', 'harga_beli', 'harga_beli + harga_beli * laba / 100', 'supplier'],
            fn (MasterItem $item) => $item->only('kode', 'nama', 'jenis', 'harga_beli', 'harga_jual', 'supplier')
        );
    }

    public function export(MasterItemFilterRequest $request)
    {
        $filename = 'master-items-' . now('Asia/Jakarta')->format('Ymd-His') . '.xlsx';

        return Excel::download(new MasterItemsExport($request->validated()), $filename);
    }

    public function formView(mixed $method, $id = 0)
    {
        if ($method == 'new') {
            $item = [];
        } else {
            $item = MasterItem::with('categories')->findOrFail($id);
        }
        $data['item'] = $item;
        $data['method'] = $method;
        $data['categories'] = Category::orderBy('nama')->get();
        return view('master_items.form.index', $data);
    }

    public function singleView(string $kode)
    {
        $data['data'] = MasterItem::with('categories')->where('kode', $kode)->firstOrFail();
        return view('master_items.single.index', $data);
    }

    public function formSubmit(MasterItemRequest $request, mixed $method, $id = 0)
    {
        $validated = $request->validated();

        // A repeated submit of the same new-item form must not create a second item.
        $token = $method == 'new' && !empty($validated['form_token']) ? 'item-form:' . $validated['form_token'] : null;
        if ($token && !Cache::add($token, true, now()->addHour())) {
            return redirect('master-items');
        }

        if ($method == 'new') {
            $data_item = new MasterItem();
            $kode = ''; // assigned from the ID once the row exists
        } else {
            $data_item = MasterItem::findOrFail($id);
            $kode = $data_item->kode;
        }

        $data_item->nama = $validated['nama'];
        $data_item->harga_beli = $validated['harga_beli'];
        $data_item->laba = $validated['laba'];
        $data_item->kode = $kode;
        $data_item->supplier = $validated['supplier'];
        $data_item->jenis = $validated['jenis'];

        $old_foto = $data_item->foto;
        if ($request->hasFile('item_image')) {
            $data_item->foto = $request->file('item_image')->store('master_items', 'public');
        } elseif ($request->boolean('remove_image')) {
            $data_item->foto = null;
        }

        try {
            DB::transaction(function () use ($data_item, $validated) {
                $data_item->save();

                // IDs are never reused, so codes stay unique even after items are deleted.
                if ($data_item->kode === '') {
                    $data_item->kode = str_pad($data_item->id, 5, '0', STR_PAD_LEFT);
                    $data_item->save();
                }

                $data_item->categories()->sync($validated['categories'] ?? []);
            });
        } catch (Throwable $e) {
            if ($token) {
                Cache::forget($token); // nothing was saved, so allow a retry
            }

            throw $e;
        }

        if ($old_foto && $old_foto !== $data_item->foto) {
            Storage::disk('public')->delete($old_foto);
        }

        return redirect('master-items');
    }

    public function delete(int $id)
    {
        MasterItem::findOrFail($id)->delete();
        return redirect('master-items');
    }

    public function updateRandomData()
    {
        $data = MasterItem::get();
        foreach ($data as $item) {
            $kode = $item->id;
            $kode = str_pad($kode, 5, '0', STR_PAD_LEFT);

            $item->harga_beli = rand(100, 1000000);
            $item->laba = rand(10, 99);
            $item->kode = $kode;
            $item->supplier = $this->getRandomSupplier();
            $item->jenis = $this->getRandomJenis();
            $item->save();
        }
    }

    private function getRandomSupplier()
    {
        $array = ['Tokopaedi','Bukulapuk','TokoBagas','E Commurz','Blublu'];
        $random = rand(0, 4);
        return $array[$random];
    }

    private function getRandomJenis()
    {
        $array = ['Obat','Alkes','Matkes','Umum','ATK'];
        $random = rand(0, 4);
        return $array[$random];
    }
}

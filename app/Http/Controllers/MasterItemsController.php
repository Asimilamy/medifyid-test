<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MasterItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MasterItemsController extends Controller
{
    public function index()
    {
        return view('master_items.index.index');
    }

    public function search(Request $request)
    {
        $data_search = MasterItem::query()
            ->when(
                $request->filled('kode'),
                fn ($q) => $q->where('kode', $request->kode)
            )
            ->when(
                $request->filled('nama'),
                fn ($q) => $q->where('nama', 'LIKE', '%' . $request->nama . '%')
            )
            ->when(
                $request->filled('hargamin'),
                fn ($q) => $q->where('harga_beli', '>=', $request->hargamin)
            )
            ->when(
                $request->filled('hargamax'),
                fn ($q) => $q->where('harga_beli', '<=', $request->hargamax)
            );

        $data_search = $data_search->select('kode', 'nama', 'jenis', 'harga_beli', 'laba', 'supplier')->orderBy('id')->get();


        return json_encode([
            'status' => 200,
            'data' => $data_search
        ]);
    }

    public function formView($method, $id = 0)
    {
        if ($method == 'new') {
            $item = [];
        } else {
            $item = MasterItem::find($id);
        }
        $data['item'] = $item;
        $data['method'] = $method;
        $data['categories'] = Category::orderBy('nama')->get();
        return view('master_items.form.index', $data);
    }

    public function singleView($kode)
    {
        $data['data'] = MasterItem::where('kode', $kode)->first();
        return view('master_items.single.index', $data);
    }

    public function formSubmit(Request $request, $method, $id = 0)
    {
        abort_unless(in_array($method, ['new', 'edit']), 404);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'item_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'harga_beli' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'laba' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'supplier' => ['required', Rule::in(MasterItem::SUPPLIERS)],
            'jenis' => ['required', Rule::in(MasterItem::JENIS)],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['integer', 'distinct', Rule::exists('categories', 'id')->whereNull('deleted_at')],
        ]);

        if ($method == 'new') {
            $data_item = new MasterItem();
            $kode = ''; // assigned from the ID once the row exists
            sleep(3);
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

        DB::transaction(function () use ($data_item, $validated) {
            $data_item->save();

            // IDs are never reused, so codes stay unique even after items are deleted.
            if ($data_item->kode === '') {
                $data_item->kode = str_pad($data_item->id, 5, '0', STR_PAD_LEFT);
                $data_item->save();
            }

            $data_item->categories()->sync($validated['categories'] ?? []);
        });

        if ($old_foto && $old_foto !== $data_item->foto) {
            Storage::disk('public')->delete($old_foto);
        }

        return redirect('master-items');
    }

    public function delete($id)
    {
        MasterItem::find($id)->delete();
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

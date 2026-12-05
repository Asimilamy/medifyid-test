<?php

namespace App\Http\Controllers;

use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    /**
     * Answer a server-side DataTables request: only the requested page is loaded.
     *
     * @param  array  $sortable  Column index => column name, or a fixed SQL expression.
     */
    protected function dataTable(Request $request, Builder $query, int $total, array $sortable, ?Closure $transform = null)
    {
        $paging = $request->validate([
            'draw' => ['nullable', 'integer'],
            'start' => ['nullable', 'integer', 'min:0'],
            'length' => ['nullable', 'integer', 'min:1', 'max:100'],
            'order' => ['nullable', 'array'],
            'order.0.column' => ['nullable', 'integer'],
            'order.0.dir' => ['nullable', 'in:asc,desc'],
        ]);

        $filtered = (clone $query)->count();
        $column = $sortable[$paging['order'][0]['column'] ?? 0] ?? reset($sortable);
        $direction = $paging['order'][0]['dir'] ?? 'asc';

        // Only values from $sortable and a validated direction reach the raw clause.
        $rows = $query
            ->orderByRaw($column . ' ' . $direction)
            ->orderBy($query->getModel()->getQualifiedKeyName())
            ->skip($paging['start'] ?? 0)
            ->take($paging['length'] ?? 10)
            ->get();

        return response()->json([
            'status' => 200,
            'draw' => (int) ($paging['draw'] ?? 0),
            'recordsTotal' => $total,
            'recordsFiltered' => $filtered,
            'data' => $transform ? $rows->map($transform) : $rows,
        ]);
    }
}

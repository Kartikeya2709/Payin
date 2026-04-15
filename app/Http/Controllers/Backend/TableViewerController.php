<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class TableViewerController extends Controller
{
    public function index()
    {
        // Get all table names
        $tables = DB::select('SHOW TABLES');
        $dbName = 'Tables_in_' . DB::getDatabaseName();

        $tableNames = array_map(function ($table) use ($dbName) {
            return $table->$dbName;
        }, $tables);

        return view('backend.table-viewer.index', compact('tableNames'));
    }

    public function fetchData(Request $request)
    {
        $table = $request->table;
        $search = $request->search;
        $perPage = $request->per_page ?? 10;

        if (!Schema::hasTable($table)) {
            return response()->json(['error' => 'Invalid table'], 400);
        }

        $columns = Schema::getColumnListing($table);

        $query = DB::table($table);

        // Apply search filter
        if ($search) {
            $query->where(function ($q) use ($columns, $search) {
                foreach ($columns as $column) {
                    $q->orWhere($column, 'LIKE', "%{$search}%");
                }
            });
        }

        // Apply pagination
        $page = $request->page ?? 1;
        $results = $query->orderBy('id', 'desc')->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'columns' => $columns,
            'rows' => $results->items(),
            'total' => $results->total(),
            'current_page' => $results->currentPage(),
            'last_page' => $results->lastPage(),
        ]);
    }
}

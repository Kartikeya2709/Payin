<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\File;
use Illuminate\Http\Request;

class LogViewerController extends Controller
{
    public function index()
    {
        $logFiles = File::files(storage_path('logs'));
        $logFileNames = collect($logFiles)
            ->map(fn($file) => $file->getFilename())
            ->filter(fn($name) => str_ends_with($name, '.log'));

        return view('backend.logs.index', compact('logFileNames'));
    }

    public function view(Request $request)
    {
        $filename = $request->get('file', 'laravel.log');
        $page = (int) $request->get('page', 1);
        $perPage = 50;

        $path = storage_path("logs/{$filename}");

        if (!File::exists($path)) {
            return response()->json(['error' => 'Log file not found'], 404);
        }

        $logs = File::get($path);
        $lines = array_filter(explode("\n", $logs)); // remove empty lines
        $lines = array_reverse($lines); // show latest logs first

        // Pagination
        $total = count($lines);
        $offset = ($page - 1) * $perPage;
        $pagedLines = array_slice($lines, $offset, $perPage);

        $entries = collect($pagedLines)->map(function ($line) {
            return [
                'level' => $this->detectLevel($line),
                'message' => $line
            ];
        })->values();

        return response()->json([
            'entries' => $entries,
            'current_page' => $page,
            'last_page' => ceil($total / $perPage),
            'total' => $total,
        ]);
    }


    private function detectLevel($line)
    {
        foreach (['ERROR', 'WARNING', 'INFO', 'DEBUG', 'CRITICAL'] as $level) {
            if (str_contains($line, $level)) return $level;
        }
        return 'LOG';
    }
}

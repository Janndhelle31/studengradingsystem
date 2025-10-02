<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Log;

class LogController extends Controller
{
    public function index()
    {
        $logs = Log::with('user')->latest()->paginate(25);
        return view('admin.logs.index', compact('logs'));
    }

    public function clearLogs()
    {
        Log::truncate(); // Deletes all records
        return redirect()->route('logs.index')->with('success', 'All logs have been cleared.');
    }
}


<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\WorkLog;
use Illuminate\Support\Facades\DB;

class WorkinghourController extends Controller
{
    public function index()
    {
        $records = WorkLog::select(
            'date',
            DB::raw('MIN(check_in) as first_check_in'),
            DB::raw('MAX(check_out) as last_check_out'),
            DB::raw('SUM(total_minutes) as total_minutes')
        )
            ->where('user_id', Auth::id())
            ->groupBy('date')
            ->orderBy('date', 'DESC')
            ->get();
        return view('employee.workinghour', compact('records'));
    }
}

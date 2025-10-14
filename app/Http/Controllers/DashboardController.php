<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Citizen;
use App\Models\Counter;
use App\Models\Department;
use App\Models\Subject;
use App\Models\SubjectRequest;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Existing counts
        $totalUsers = User::count();
      

        // Leave request counts
        $query = LeaveRequest::query();

        if (Auth::user()->role === 'admin' && $request->employee_id) {
            $query->where('user_id', $request->employee_id)
                  ->where('start_date', '>=', now()->subMonths(6));
        } elseif (Auth::user()->role !== 'admin') {
            $query->where('user_id', Auth::id());
        }

        $leaves = $query->get();
        $totalApproved = $leaves->where('status', 'Approved')->count();
        $totalRejected = $leaves->where('status', 'Rejected')->count();
        $totalPending  = $leaves->where('status', 'Pending')->count();

        // Employees list for admin dropdown
        $employees = Auth::user()->role === 'admin' ? User::where('role', 'employee')->get() : [];

        return view('dashboard', compact(
            'totalUsers',
            
            'totalApproved',
            'totalRejected',
            'totalPending',
            'employees'
        ));
    }
}

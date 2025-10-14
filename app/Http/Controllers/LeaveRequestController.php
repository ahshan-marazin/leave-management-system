<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LeaveRequestController extends Controller
{
    // Apply auth middleware
    public function __construct()
    {
        $this->middleware('auth');
    }

    // Display all leaves (Admin) or own leaves (Employee)
    public function index(Request $request)
    {
        $employees = User::where('role', 'employee')->get(); // For dropdown

        $query = LeaveRequest::with('user')->latest();

        // If admin selected an employee, filter by user_id and last 6 months
        if (Auth::user()->role === 'admin' && $request->employee_id) {
            $query->where('user_id', $request->employee_id)
                ->where('start_date', '>=', now()->subMonths(6));
        } elseif (Auth::user()->role !== 'admin') {
            // Employee sees only own leaves
            $query->where('user_id', Auth::id());
        }

        $leaves = $query->get();

        return view('leaves.index', compact('leaves', 'employees'));
    }


    // Show form to create leave request 
    public function create()
    {
        return view('leaves.create');
    }

    // Store leave request
    public function store(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'reason' => 'required|string|max:500',
        ]);

        LeaveRequest::create([
            'user_id' => Auth::id(),
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'status' => 'Pending'
        ]);

        return redirect()->route('leave-requests.index')->with('success', 'Leave requested successfully.');
    }

    // Approve leave (Admin only)
    public function approve(LeaveRequest $leave)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $leave->update(['status' => 'Approved']);
        return back()->with('success', 'Leave approved successfully.');
    }


    // Reject leave (Admin only)
    public function reject(LeaveRequest $leave)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $leave->update(['status' => 'Rejected']);
        return back()->with('success', 'Leave rejected successfully.');
    }


        public function markAllRead()
    {
        LeaveRequest::where('user_id', Auth::id())
            ->whereIn('status', ['Approved', 'Rejected'])
            ->update(['is_read' => true]);

        return back()->with('success', 'All notifications marked as read.');
    }


    // Delete leave (Admin only)
   public function destroy(LeaveRequest $leave_request)
{
    if (Auth::user()->role !== 'admin') {
        abort(403, 'Unauthorized action.');
    }

    $leave_request->delete();

    return back()->with('success', 'Leave deleted successfully.');
}

}

<?php

namespace App\Http\Controllers\Department;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $head    = auth()->user()->departmentHead;
        $reports = Report::with(['student.user', 'course'])
            ->latest()
            ->get();

        return view('department.reports', compact('head', 'reports'));
    }

    public function update(Request $request, Report $report)
    {
        $request->validate([
            'status'   => 'required|in:in_review,resolved',
            'reponse'  => 'nullable|string',
        ]);

        $report->update([
            'status'  => $request->status,
            'reponse' => $request->reponse,
        ]);

        return back()->with('success', 'Report updated successfully.');
    }
}
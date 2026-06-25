<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use Illuminate\Http\Request;

class CertificateController extends Controller 
{
    public function index(Request $request) 
    {
        $query = Certificate::with(['user', 'course'])->latest();
        
        // Search filter (by student name, email, or certificate ID)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('user', function($u) use ($search) {
                    $u->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                })->orWhere('certificate_uid', 'like', "%{$search}%");
            });
        }
        
        // Filter by course
        if ($request->filled('course_id') && $request->course_id != '') {
            $query->where('course_id', $request->course_id);
        }
        
        // Filter by date range
        if ($request->filled('date_filter')) {
            switch ($request->date_filter) {
                case 'today':
                    $query->whereDate('created_at', today());
                    break;
                case 'week':
                    $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'month':
                    $query->whereMonth('created_at', now()->month);
                    break;
                case 'year':
                    $query->whereYear('created_at', now()->year);
                    break;
            }
        }
        
        $certificates = $query->paginate(15);
        
        // Get all courses for filter dropdown
        $courses = Course::where('status', 'published')
            ->orderBy('title')
            ->get(['id', 'title']);
        
        return view('admin.certificates.index', compact('certificates', 'courses'));
    }
}
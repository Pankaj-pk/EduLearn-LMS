<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{User,Course,Payment,Enrollment,Certificate,Category};
use Illuminate\Http\Request;

class ReportController extends Controller {
    public function index(Request $r) {
        $days = $r->period ?? 30;
        $from = now()->subDays($days);
        $data = [
            'revenue'    => Payment::where('status','completed')->where('created_at','>=',$from)->sum('amount'),
            'new_students'=>User::where('role','student')->where('created_at','>=',$from)->count(),
            'enrollments'=> Enrollment::where('created_at','>=',$from)->count(),
            'certs'      => Certificate::where('created_at','>=',$from)->count(),
        ];
        $top_revenue = Payment::with('course')->where('type','course')->where('status','completed')
            ->selectRaw('item_id, SUM(amount) as total, COUNT(*) as sales')
            ->groupBy('item_id')->orderByDesc('total')->limit(10)->get();
        $cat_stats = Category::withCount(['courses'=>fn($q)=>$q->where('status','published')])->withSum(['courses'=>fn($q)=>$q->where('status','published')],'total_enrolled')->get();
        return view('admin.reports.index',compact('data','top_revenue','cat_stats','days'));
    }
    public function export($type) {
        $headers = ['Content-Type'=>'text/csv','Content-Disposition'=>"attachment; filename={$type}_report.csv"];
        $callback = function() use($type) {
            $out = fopen('php://output','w');
            if ($type==='students') {
                fputcsv($out,['ID','Name','Email','Enrolled','Joined']);
                User::where('role','student')->withCount('enrollments')->get()->each(fn($u)=>fputcsv($out,[$u->id,$u->name,$u->email,$u->enrollments_count,$u->created_at->format('Y-m-d')]));
            } elseif ($type==='payments') {
                fputcsv($out,['ID','User','Type','Amount','Status','Date']);
                Payment::with('user')->get()->each(fn($p)=>fputcsv($out,[$p->id,$p->user->name,$p->type,$p->amount,$p->status,$p->created_at->format('Y-m-d')]));
            }
            fclose($out);
        };
        return response()->stream($callback, 200, $headers);
    }
}

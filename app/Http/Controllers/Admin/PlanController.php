<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PlanController extends Controller {
    public function index() {
        $plans = SubscriptionPlan::withCount(['subscriptions'=>fn($q)=>$q->where('is_active',true)])->get();
        return view('admin.plans.index',compact('plans'));
    }
    public function store(Request $r) {
        $r->validate(['name'=>'required','price'=>'required|numeric','duration_days'=>'required|integer']);
        $features = array_filter(array_map('trim',explode("\n",$r->features??'')));
        SubscriptionPlan::create(['name'=>$r->name,'slug'=>Str::slug($r->name),'description'=>$r->description,'price'=>$r->price,'duration_days'=>$r->duration_days,'features'=>array_values($features),'is_popular'=>$r->boolean('is_popular'),'is_active'=>$r->boolean('is_active',true)]);
        return back()->with('success','Plan created.');
    }
    public function edit($id) {
        $plan = SubscriptionPlan::findOrFail($id);
        $plans = SubscriptionPlan::withCount(['subscriptions'=>fn($q)=>$q->where('is_active',true)])->get();
        return view('admin.plans.index',compact('plans','plan'));
    }
    public function update(Request $r,$id) {
        $features = array_filter(array_map('trim',explode("\n",$r->features??'')));
        SubscriptionPlan::findOrFail($id)->update(['name'=>$r->name,'price'=>$r->price,'duration_days'=>$r->duration_days,'description'=>$r->description,'features'=>array_values($features),'is_popular'=>$r->boolean('is_popular'),'is_active'=>$r->boolean('is_active',true)]);
        return back()->with('success','Plan updated.');
    }
    public function destroy($id) {
        SubscriptionPlan::findOrFail($id)->delete();
        return back()->with('success','Plan deleted.');
    }
}

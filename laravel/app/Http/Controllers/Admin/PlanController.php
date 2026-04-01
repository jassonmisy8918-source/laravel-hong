<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PlanRequest;
use App\Models\Plan;
use App\Models\Expert;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::with('expert')->latest()->paginate(20);
        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        $experts = Expert::where('is_active', true)->get();
        return view('admin.plans.form', compact('experts'));
    }

    public function store(PlanRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('home_logo')) {
            $data['home_logo'] = $request->file('home_logo')->store('logos', 'public');
        }
        if ($request->hasFile('away_logo')) {
            $data['away_logo'] = $request->file('away_logo')->store('logos', 'public');
        }
        Plan::create($data);
        return redirect()->route('admin.plans.index')->with('success', '方案添加成功');
    }

    public function edit(Plan $plan)
    {
        $experts = Expert::where('is_active', true)->get();
        return view('admin.plans.form', compact('plan', 'experts'));
    }

    public function update(PlanRequest $request, Plan $plan)
    {
        $data = $request->validated();
        if ($request->hasFile('home_logo')) {
            $data['home_logo'] = $request->file('home_logo')->store('logos', 'public');
        } else {
            unset($data['home_logo']);
        }
        if ($request->hasFile('away_logo')) {
            $data['away_logo'] = $request->file('away_logo')->store('logos', 'public');
        } else {
            unset($data['away_logo']);
        }
        $plan->update($data);
        return redirect()->route('admin.plans.index')->with('success', '方案更新成功');
    }

    public function destroy(Plan $plan)
    {
        $plan->delete();
        return redirect()->route('admin.plans.index')->with('success', '方案删除成功');
    }
}

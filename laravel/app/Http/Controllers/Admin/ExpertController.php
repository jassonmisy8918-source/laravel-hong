<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ExpertRequest;
use App\Models\Expert;

class ExpertController extends Controller
{
    public function index()
    {
        $experts = Expert::orderBy('rank', 'desc')->paginate(20);
        return view('admin.experts.index', compact('experts'));
    }

    public function create()
    {
        return view('admin.experts.form');
    }

    public function store(ExpertRequest $request)
    {
        $data = $request->validated();
        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        }
        Expert::create($data);
        return redirect()->route('admin.experts.index')->with('success', '专家添加成功');
    }

    public function edit(Expert $expert)
    {
        return view('admin.experts.form', compact('expert'));
    }

    public function update(ExpertRequest $request, Expert $expert)
    {
        $data = $request->validated();
        if ($request->hasFile('avatar')) {
            $data['avatar'] = $request->file('avatar')->store('avatars', 'public');
        } else {
            unset($data['avatar']);
        }
        $expert->update($data);
        return redirect()->route('admin.experts.index')->with('success', '专家更新成功');
    }

    public function destroy(Expert $expert)
    {
        $expert->delete();
        return redirect()->route('admin.experts.index')->with('success', '专家删除成功');
    }
}

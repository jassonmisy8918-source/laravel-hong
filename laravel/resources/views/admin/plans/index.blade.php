@extends('admin.layout')
@section('content')
<div class="card">
    <div class="header-bar">
        <h2>方案管理</h2>
        <a href="{{ route('admin.plans.create') }}" class="btn btn-primary">+ 添加方案</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>专家</th>
                <th>类型</th>
                <th>赛事</th>
                <th>对阵</th>
                <th>标题</th>
                <th>状态</th>
                <th>时间</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            @forelse($plans as $plan)
            <tr>
                <td>{{ $plan->expert->name ?? '—' }}</td>
                <td>{{ $plan->sport_type == 1 ? '足球' : '篮球' }}</td>
                <td>{{ $plan->match_name }}</td>
                <td>{{ $plan->home_team }} VS {{ $plan->away_team }}</td>
                <td>{{ Str::limit($plan->title, 30) }}</td>
                <td>
                    @if($plan->status == 0) <span style="color:#999;">未开始</span>
                    @elseif($plan->status == 1) <span style="color:#e65100;">已红</span>
                    @else <span style="color:#999;">未红</span>
                    @endif
                </td>
                <td>{{ $plan->created_at->format('m-d H:i') }}</td>
                <td>
                    <a href="{{ route('admin.plans.edit', $plan) }}" class="btn btn-primary btn-sm">编辑</a>
                    <form action="{{ route('admin.plans.destroy', $plan) }}" method="POST" style="display:inline;" onsubmit="return confirm('确认删除？')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">删除</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;color:#999;">暂无方案</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $plans->links() }}
</div>
@endsection

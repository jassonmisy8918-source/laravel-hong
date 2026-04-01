@extends('admin.layout')
@section('content')
<div class="card">
    <div class="header-bar">
        <h2>专家管理</h2>
        <a href="{{ route('admin.experts.create') }}" class="btn btn-primary">+ 添加专家</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>头像</th>
                <th>名称</th>
                <th>类型</th>
                <th>连红</th>
                <th>命中</th>
                <th>命中率</th>
                <th>排名权重</th>
                <th>操作</th>
            </tr>
        </thead>
        <tbody>
            @forelse($experts as $expert)
            <tr>
                <td>
                    @if($expert->avatar)
                        <img src="{{ asset('storage/' . $expert->avatar) }}" class="avatar-preview">
                    @else
                        <span style="color:#ccc;">无</span>
                    @endif
                </td>
                <td>{{ $expert->name }}</td>
                <td>{{ $expert->sport_type == 1 ? '足球' : '篮球' }}</td>
                <td><span style="color:#e65100;">{{ $expert->win_streak }}连红</span></td>
                <td>{{ $expert->total_hits }}中{{ $expert->total_plans }}</td>
                <td>{{ $expert->hit_rate }}%</td>
                <td>{{ $expert->rank }}</td>
                <td>
                    <a href="{{ route('admin.experts.edit', $expert) }}" class="btn btn-primary btn-sm">编辑</a>
                    <form action="{{ route('admin.experts.destroy', $expert) }}" method="POST" style="display:inline;" onsubmit="return confirm('确认删除？')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">删除</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="8" style="text-align:center;color:#999;">暂无专家</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $experts->links() }}
</div>
@endsection

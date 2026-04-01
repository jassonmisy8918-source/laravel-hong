@extends('admin.layout')
@section('content')
<div class="card">
    <h2>{{ isset($expert) ? '编辑专家' : '添加专家' }}</h2>
    <form method="POST" action="{{ isset($expert) ? route('admin.experts.update', $expert) : route('admin.experts.store') }}" enctype="multipart/form-data">
        @csrf
        @if(isset($expert)) @method('PUT') @endif

        <div class="form-row">
            <div class="form-group">
                <label>名称 *</label>
                <input type="text" name="name" value="{{ old('name', $expert->name ?? '') }}" required>
            </div>
            <div class="form-group">
                <label>头像</label>
                @if(isset($expert) && $expert->avatar)
                    <div style="margin-bottom:8px;"><img src="{{ asset('storage/' . $expert->avatar) }}" style="width:60px;height:60px;border-radius:50%;object-fit:cover;"></div>
                @endif
                <input type="file" name="avatar" accept="image/*">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>类型 *</label>
                <select name="sport_type">
                    <option value="1" {{ old('sport_type', $expert->sport_type ?? 1) == 1 ? 'selected' : '' }}>足球</option>
                    <option value="2" {{ old('sport_type', $expert->sport_type ?? 1) == 2 ? 'selected' : '' }}>篮球</option>
                </select>
            </div>
            <div class="form-group">
                <label>排名权重</label>
                <input type="number" name="rank" value="{{ old('rank', $expert->rank ?? 0) }}" min="0">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>连红数</label>
                <input type="number" name="win_streak" value="{{ old('win_streak', $expert->win_streak ?? 0) }}" min="0">
            </div>
            <div class="form-group">
                <label>命中率 (%)</label>
                <input type="number" name="hit_rate" value="{{ old('hit_rate', $expert->hit_rate ?? 0) }}" min="0" max="100" step="0.01">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>命中数</label>
                <input type="number" name="total_hits" value="{{ old('total_hits', $expert->total_hits ?? 0) }}" min="0">
            </div>
            <div class="form-group">
                <label>方案总数</label>
                <input type="number" name="total_plans" value="{{ old('total_plans', $expert->total_plans ?? 0) }}" min="0">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>擅长领域</label>
                <input type="text" name="expertise" value="{{ old('expertise', $expert->expertise ?? '') }}" placeholder="如: 意甲 86%, 西甲 83%">
            </div>
            <div class="form-group">
                <label>预测类型</label>
                <input type="text" name="predict_type" value="{{ old('predict_type', $expert->predict_type ?? '') }}" placeholder="如: 让球, 胜平负">
            </div>
        </div>

        @if($errors->any())
            <div style="color:red;margin-bottom:10px;">
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif

        <button type="submit" class="btn btn-primary">{{ isset($expert) ? '更新' : '添加' }}</button>
        <a href="{{ route('admin.experts.index') }}" class="btn" style="background:#eee;color:#333;">取消</a>
    </form>
</div>
@endsection

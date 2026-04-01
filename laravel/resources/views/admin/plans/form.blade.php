@extends('admin.layout')
@section('content')
<div class="card">
    <h2>{{ isset($plan) ? '编辑方案' : '添加方案' }}</h2>
    <form method="POST" action="{{ isset($plan) ? route('admin.plans.update', $plan) : route('admin.plans.store') }}" enctype="multipart/form-data">
        @csrf
        @if(isset($plan)) @method('PUT') @endif

        <div class="form-row">
            <div class="form-group">
                <label>关联专家 *</label>
                <select name="expert_id" required>
                    <option value="">请选择专家</option>
                    @foreach($experts as $expert)
                        <option value="{{ $expert->id }}" {{ old('expert_id', $plan->expert_id ?? '') == $expert->id ? 'selected' : '' }}>
                            {{ $expert->name }} ({{ $expert->sport_type == 1 ? '足球' : '篮球' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>类型 *</label>
                <select name="sport_type">
                    <option value="1" {{ old('sport_type', $plan->sport_type ?? 1) == 1 ? 'selected' : '' }}>足球</option>
                    <option value="2" {{ old('sport_type', $plan->sport_type ?? 1) == 2 ? 'selected' : '' }}>篮球</option>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>方案标题 *</label>
            <input type="text" name="title" value="{{ old('title', $plan->title ?? '') }}" required placeholder="如: 不中返还 世欧预 乌克兰 VS 瑞典">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>赛事名称</label>
                <input type="text" name="match_name" value="{{ old('match_name', $plan->match_name ?? '') }}" placeholder="如: 西甲, 英超, 世欧预">
            </div>
            <div class="form-group">
                <label>比赛时间</label>
                <input type="datetime-local" name="match_time" value="{{ old('match_time', isset($plan) && $plan->match_time ? $plan->match_time->format('Y-m-d\TH:i') : '') }}">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>主队 *</label>
                <input type="text" name="home_team" value="{{ old('home_team', $plan->home_team ?? '') }}" required>
            </div>
            <div class="form-group">
                <label>主队国旗/队标</label>
                @if(isset($plan) && $plan->home_logo)
                    <div style="margin-bottom:6px;"><img src="{{ asset('storage/' . $plan->home_logo) }}" style="width:36px;height:24px;object-fit:cover;border:1px solid #eee;"></div>
                @endif
                <input type="file" name="home_logo" accept="image/*">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>客队 *</label>
                <input type="text" name="away_team" value="{{ old('away_team', $plan->away_team ?? '') }}" required>
            </div>
            <div class="form-group">
                <label>客队国旗/队标</label>
                @if(isset($plan) && $plan->away_logo)
                    <div style="margin-bottom:6px;"><img src="{{ asset('storage/' . $plan->away_logo) }}" style="width:36px;height:24px;object-fit:cover;border:1px solid #eee;"></div>
                @endif
                <input type="file" name="away_logo" accept="image/*">
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>预测类型</label>
                <select name="predict_type">
                    <option value="">请选择</option>
                    <option value="让球" {{ old('predict_type', $plan->predict_type ?? '') == '让球' ? 'selected' : '' }}>让球</option>
                    <option value="大小" {{ old('predict_type', $plan->predict_type ?? '') == '大小' ? 'selected' : '' }}>大小</option>
                    <option value="胜平负" {{ old('predict_type', $plan->predict_type ?? '') == '胜平负' ? 'selected' : '' }}>胜平负</option>
                </select>
            </div>
            <div class="form-group">
                <label>盘口</label>
                <input type="text" name="handicap" value="{{ old('handicap', $plan->handicap ?? '') }}" placeholder="如: 2/2.5球, -1球">
            </div>
        </div>

        <div class="form-group">
            <label>方案内容</label>
            <textarea name="content" rows="6" placeholder="输入方案分析内容...">{{ old('content', $plan->content ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label>状态</label>
            <select name="status">
                <option value="0" {{ old('status', $plan->status ?? 0) == 0 ? 'selected' : '' }}>未开始</option>
                <option value="1" {{ old('status', $plan->status ?? 0) == 1 ? 'selected' : '' }}>已红</option>
                <option value="2" {{ old('status', $plan->status ?? 0) == 2 ? 'selected' : '' }}>未红</option>
            </select>
        </div>

        @if($errors->any())
            <div style="color:red;margin-bottom:10px;">
                @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
            </div>
        @endif

        <button type="submit" class="btn btn-primary">{{ isset($plan) ? '更新' : '添加' }}</button>
        <a href="{{ route('admin.plans.index') }}" class="btn" style="background:#eee;color:#333;">取消</a>
    </form>
</div>
@endsection

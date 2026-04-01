@extends('layouts.front')

@section('title', $expert->name . '的专家个人主页 - 出奇体育')
@section('keywords', $expert->name . ',赛事分析,足球预测,专家观点')
@section('description', $expert->name . '为您提供专业的足球篮球赛事分析及预测观点')

@push('styles')
<link rel="stylesheet" type="text/css" href="/files/app.cqty.expert.css">
<link rel="stylesheet" type="text/css" media="screen and (max-width: 960px)" href="/files/app.cqty.expert.h5.css">
@endpush

@section('content')
        <script>
            WPAGE.searchPage({ action: '/search/', placeholder: '分析师搜索' });
        </script>

        <div class="aio-sys-body aio-padd-v">
            <div class="aio-layout aio-layout-nav">
                <a class="aio-item" href="/">首页</a>
                <a class="aio-item" href="/">出奇方案</a>
                <span class="aio-item" data-position="nav">分析师个人主页</span>
            </div>
            <div class="aio-layout aio-layout-auto aio-sys-render"><div class="app-user-people wrapper ai-dom-uuid">
        <div id="dom_content">
            <div class="aio-layout-left expert-profile-left">
                <div class="card author-wrap author-info-box aio-layout-box">
                    <div class="author-info-wrap">
                        <div class="author-info">
                            <div class="avatar" data-dot="3" style="background-image: url({{ $expert->avatar ? asset('storage/'.$expert->avatar) : '' }})">
                            </div>
                            <div class="author-content">
                                <h4 class="name ellipsis">{{ $expert->name }}</h4>
                                <div class="recent" data-aio-model="recent">
                                    @if($expert->win_streak > 0)<span class="app-tag light red">{{ $expert->win_streak }}连红</span>@endif
                                    <span class="app-tag light blue">{{ $expert->total_hits }}中{{ $expert->total_plans }}</span>
                                </div>
                                <div class="tags" data-aio-model="goodat">
                                    @if($expert->expertise)
                                        @foreach(explode(',', $expert->expertise) as $tag)
                                        <span class="app-tag dark">{{ trim($tag) }}</span>
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="aio-layout-box card sports">
                    <div class="profile-header" id="type_switch">
                        <div class="tabs">
                            <a class="tab-item active">{{ $expert->sport_type == 1 ? '足球' : '篮球' }}</a>
                        </div>
                    </div>
                    <div class="profile-info clearfix">
                        <div class="states">
                            <!-- 第一行：三个圆 + 近5场折线图 -->
                            <h3 class="title">近期战绩</h3>
                            <div class="stats-row" style="display:flex;align-items:center;padding:20px 15px;gap:20px;">
                                <div class="grid clearfix" style="flex-shrink:0;display:flex;gap:15px;">
                                    <div class="gird-item">
                                        <p class="gird-content">
                                            <span class="s1">{{ $expert->total_hits }}中{{ $expert->total_plans }}</span>
                                            <span class="s2">近期发单</span>
                                        </p>
                                    </div>
                                    <div class="gird-item">
                                        <p class="gird-content">
                                            <span class="s1">{{ intval($expert->hit_rate) }}%</span>
                                            <span class="s2">命中</span>
                                        </p>
                                    </div>
                                    <div class="gird-item">
                                        <p class="gird-content">
                                            <span class="s1" style="color:#f2330e;">{{ $expert->win_streak }}连红</span>
                                            <span class="s2">当前连红</span>
                                        </p>
                                    </div>
                                </div>
                                <div style="flex:1;height:160px;min-width:0;">
                                    <canvas id="hitRateChart"></canvas>
                                </div>
                            </div>

                            <!-- 第二行：7天走势 + 饼图 -->
                            <div style="border-top:1px solid #eee;padding:20px 15px;">
                                <div style="display:flex;align-items:center;gap:20px;">
                                    <div style="flex:1;height:200px;min-width:0;">
                                        <canvas id="trendChart"></canvas>
                                    </div>
                                    <div style="width:160px;height:160px;flex-shrink:0;">
                                        <canvas id="pieChart"></canvas>
                                    </div>
                                </div>
                                <div style="display:flex;align-items:center;justify-content:space-between;margin-top:10px;font-size:14px;color:#666;">
                                    <div>
                                        <span>7天走势（最多展示15场）</span>
                                        <span style="color:#f2330e;font-weight:bold;margin-left:10px;">{{ $redCount }}红</span>
                                        <span style="color:#41a4de;margin-left:6px;">{{ $drawCount }}走</span>
                                        <span style="color:#333;margin-left:6px;">{{ $blackCount }}黑</span>
                                    </div>
                                </div>
                            </div>

                            <!-- 第三行：联赛统计 + 类型统计 -->
                            <div style="display:flex;gap:20px;padding:20px 15px;border-top:1px solid #eee;">
                                @if($leagueStats->count() > 0)
                                <div style="flex:1;">
                                    <h4 style="font-size:18px;font-weight:bold;margin-bottom:12px;">联赛统计</h4>
                                    <table style="width:100%;border-collapse:collapse;font-size:14px;">
                                        <thead>
                                            <tr style="border-bottom:2px solid #eee;color:#999;">
                                                <th style="text-align:left;padding:8px 0;font-weight:normal;">联赛</th>
                                                <th style="text-align:center;padding:8px 0;font-weight:normal;">战绩</th>
                                                <th style="text-align:right;padding:8px 0;font-weight:normal;">命中率</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($leagueStats as $stat)
                                            <tr style="border-bottom:1px solid #f5f5f5;">
                                                <td style="padding:10px 0;color:#ff6a00;font-weight:500;">{{ $stat['league'] }}</td>
                                                <td style="padding:10px 0;text-align:center;">{{ $stat['hits'] }}中{{ $stat['total'] }}</td>
                                                <td style="padding:10px 0;text-align:right;">{{ $stat['rate'] }}%</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @endif
                                @if($typeStats->count() > 0)
                                <div style="flex:1;">
                                    <h4 style="font-size:18px;font-weight:bold;margin-bottom:12px;">类型统计</h4>
                                    <table style="width:100%;border-collapse:collapse;font-size:14px;">
                                        <thead>
                                            <tr style="border-bottom:2px solid #eee;color:#999;">
                                                <th style="text-align:left;padding:8px 0;font-weight:normal;">方案类型</th>
                                                <th style="text-align:center;padding:8px 0;font-weight:normal;">战绩</th>
                                                <th style="text-align:right;padding:8px 0;font-weight:normal;">命中率</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($typeStats as $stat)
                                            <tr style="border-bottom:1px solid #f5f5f5;">
                                                <td style="padding:10px 0;color:#ff6a00;font-weight:500;">{{ $stat['type'] }}</td>
                                                <td style="padding:10px 0;text-align:center;">{{ $stat['hits'] }}中{{ $stat['total'] }}</td>
                                                <td style="padding:10px 0;text-align:right;">{{ $stat['rate'] }}%</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="aio-layout-right expert-profile-right">
                <div class="aio-layout-box aio-padd-vh2 news">
                    <h2 class="icon-draft">最新方案</h2>
                    <div class="card-wrap">
                        <ul class="card-list" id="news">
                            @forelse($latestPlans as $plan)
                            <li class="card-item" data-status="{{ $plan->status ?? '未完场' }}">
                                <a href="{{ route('plan.show', $plan) }}" target="_blank">
                                    <div class="scheme-content">
                                        <p class="desc ellipsis">{{ $plan->match_name }} {{ $plan->home_team }} VS {{ $plan->away_team }}</p>
                                        <h4 class="title ellipsis"><span class="app-tag plain">{{ $plan->predict_type }}</span>{{ $plan->home_team }} VS {{ $plan->away_team }}</h4>
                                        <div class="actions">
                                            <span class="label">
                                                <em>{{ $plan->match_name }}</em>
                                            </span>
                                            <span class="after-time">{{ $plan->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                    <i class="match-status" data-status="{{ $plan->status ?? '未完场' }}"></i>
                                </a>
                            </li>
                            @empty
                            <li class="card-item" style="text-align:center;padding:40px;color:#999;">暂无方案</li>
                            @endforelse
                        </ul>
                    </div>
                </div>

                <div class="aio-layout-box aio-padd-vh2 historys">
                    <h2 class="icon-draft">历史方案<em>(共{{ $totalPlansCount }}篇)</em></h2>
                    <div class="card-wrap">
                        <ul class="card-list" id="history">
                            @forelse($historyPlans as $plan)
                            <li class="card-item" data-status="{{ $plan->status ?? '赢' }}">
                                <a href="{{ route('plan.show', $plan) }}" target="_blank">
                                    <div class="scheme-content">
                                        <p class="desc ellipsis">{{ $plan->match_name }} {{ $plan->home_team }} VS {{ $plan->away_team }}</p>
                                        <h4 class="title ellipsis"><span class="app-tag plain">{{ $plan->predict_type }}</span>{{ $plan->home_team }} VS {{ $plan->away_team }}</h4>
                                        <div class="actions">
                                            <span class="label">
                                                <em>{{ $plan->match_name }}</em>
                                            </span>
                                            <span class="after-time">{{ $plan->created_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                    <i class="match-status" data-status="{{ $plan->status ?? '赢' }}"></i>
                                </a>
                            </li>
                            @empty
                            <li class="card-item" style="text-align:center;padding:40px;color:#999;">暂无历史方案</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div></div>
        </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
$(function() {
    // 1. 近5场命中率折线图
    var hitRateData = @json($recentHitRates);
    var hitLabels = hitRateData.map(function(_, i) { return '近期' + (i + 1) + '场'; });
    new Chart(document.getElementById('hitRateChart'), {
        type: 'line',
        data: {
            labels: hitLabels,
            datasets: [{
                data: hitRateData,
                borderColor: '#f2330e',
                backgroundColor: 'rgba(242,51,14,0.08)',
                fill: true,
                tension: 0.3,
                pointRadius: 5,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#f2330e',
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: { min: 0, max: 100, ticks: { callback: function(v) { return v + '%'; }, stepSize: 25 }, grid: { color: 'rgba(242,51,14,0.08)' } },
                x: { grid: { display: false } }
            }
        }
    });

    // 2. 走势折线图（红=上方, 走=中间, 黑=下方）
    var trendRaw = @json($trendData);
    var trendLabels = trendRaw.map(function(_, i) { return '第' + (i + 1) + '场'; });
    var trendValues = trendRaw.map(function(s) {
        if (s === 1) return 2;  // 红 → 上
        if (s === 0) return 1;  // 走 → 中
        return 0;               // 黑 → 下
    });
    var trendColors = trendRaw.map(function(s) {
        if (s === 1) return '#f2330e';
        if (s === 0) return '#41a4de';
        return '#333';
    });
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [{
                data: trendValues,
                borderColor: '#ccc',
                pointRadius: 7,
                pointBackgroundColor: trendColors,
                pointBorderColor: trendColors,
                pointBorderWidth: 2,
                fill: false,
                tension: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } },
            scales: {
                y: {
                    min: -0.5, max: 2.5,
                    ticks: {
                        callback: function(v) {
                            if (v === 2) return '红';
                            if (v === 1) return '走';
                            if (v === 0) return '黑';
                            return '';
                        },
                        stepSize: 1, font: { size: 14, weight: 'bold' }
                    },
                    grid: { color: '#eee' }
                },
                x: { ticks: { maxRotation: 45, font: { size: 11 } }, grid: { display: false } }
            }
        }
    });

    // 3. 饼图
    var redPct = {{ $trendTotal > 0 ? round($redCount / $trendTotal * 100) : 0 }};
    var drawPct = {{ $trendTotal > 0 ? round($drawCount / $trendTotal * 100) : 0 }};
    var blackPct = {{ $trendTotal > 0 ? round($blackCount / $trendTotal * 100) : 0 }};
    new Chart(document.getElementById('pieChart'), {
        type: 'doughnut',
        data: {
            labels: ['红 ' + redPct + '%', '走 ' + drawPct + '%', '黑 ' + blackPct + '%'],
            datasets: [{
                data: [{{ $redCount }}, {{ $drawCount }}, {{ $blackCount }}],
                backgroundColor: ['#f2330e', '#41a4de', '#333'],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '60%',
            plugins: {
                legend: { position: 'right', labels: { usePointStyle: true, pointStyle: 'circle', padding: 10, font: { size: 12 } } }
            }
        }
    });
});
</script>
@endpush

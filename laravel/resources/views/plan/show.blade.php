@extends('layouts.front')

@section('title', $plan->home_team . ' vs ' . $plan->away_team . '_' . $plan->match_name . '_赛事分析 - 出奇体育')
@section('keywords', $plan->home_team . ',' . $plan->away_team . ',' . $plan->match_name . ',' . $plan->expert->name)
@section('description', '出奇体育专家' . $plan->expert->name . '为您提供' . $plan->match_name . '赛事中' . $plan->home_team . ' vs ' . $plan->away_team . '的分析预测观点')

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
                <span class="aio-item" data-position="nav">分析师方案</span>
            </div>
            <div class="aio-layout aio-layout-auto aio-sys-render">
                <div class="wrapper programme-details match-info-only ai-dom-uuid">
                    <div class="aio-layout-left match-info-left" id="dom_content">
                        <div class="card author-wrap author-info-box aio-layout-box" id="userInfo">
                            <div class="author-info-wrap">
                                <a class="author-info" href="{{ route('expert.profile', $plan->expert) }}">
                                    <div class="avatar" data-dot="3" style="background-image: url({{ $plan->expert->avatar ? asset('storage/'.$plan->expert->avatar) : '' }})">
                                    </div>
                                    <div class="author-content">
                                        <h4 class="name ellipsis">{{ $plan->expert->name }}</h4>
                                        <div class="recent" data-aio-model="recent">
                                            @if($plan->expert->win_streak > 0)<span class="app-tag light red">{{ $plan->expert->win_streak }}连红</span>@endif
                                            <span class="app-tag light blue">{{ $plan->expert->total_hits }}中{{ $plan->expert->total_plans }}</span>
                                        </div>
                                        <div class="tags" data-aio-model="goodat">
                                            @if($plan->expert->expertise)
                                                @foreach(explode(',', $plan->expert->expertise) as $tag)
                                                <span class="app-tag dark">{{ trim($tag) }}</span>
                                                @endforeach
                                            @endif
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                        <div class="card detail-article aio-layout-box">
                            <h2 class="article-title">{{ $plan->match_name }} {{ $plan->home_team }} VS {{ $plan->away_team }}</h2>
                            <div class="detail-content">
                                <div class="match-box">
                                    <div class="match-top" data-sportid="{{ $plan->sport_type }}">
                                        <span>{{ $plan->match_name }}</span>
                                        <span>{{ $plan->sport_type == 1 ? '足球' : '篮球' }}</span>
                                        @if($plan->match_time)
                                        <span>{{ $plan->match_time->format('m-d H:i') }}</span>
                                        @endif
                                    </div>
                                    <div class="martch-content">
                                        <i class="match-status" data-status="{{ $plan->status ?? '未完场' }}"></i>
                                        <div class="team team-home">
                                            @if($plan->home_logo)
                                            <span class="icon" style="background-image: url({{ asset('storage/'.$plan->home_logo) }})"></span>
                                            @endif
                                            <h4 class="name">{{ $plan->home_team }}</h4>
                                        </div>
                                        <div class="center match-result-label" data-result="{{ $plan->status ?? '未完场' }}">
                                            <img src="/img/VS@2x.png" alt="VS" style="width:60px;height:auto;">
                                        </div>
                                        <div class="team team-away">
                                            @if($plan->away_logo)
                                            <span class="icon" style="background-image: url({{ asset('storage/'.$plan->away_logo) }})"></span>
                                            @endif
                                            <h4 class="name">{{ $plan->away_team }}</h4>
                                        </div>
                                    </div>
                                    @if($plan->predict_type || $plan->handicap)
                                    <div class="match-vote">
                                        @if($plan->predict_type)
                                        <div class="title">{{ $plan->predict_type }}</div>
                                        @endif
                                        @if($plan->handicap)
                                        <div class="item">{{ $plan->handicap }}</div>
                                        @endif
                                    </div>
                                    @endif
                                </div>

                                <div class="other">
                                    <div class="left">
                                        <span>{{ $plan->created_at->diffForHumans() }}发布 ({{ $plan->created_at->format('Y-m-d H:i') }})</span>
                                    </div>
                                </div>

                                @if($plan->content)
                                <div class="unlock-box" style="padding:20px;">
                                    {!! nl2br(e($plan->content)) !!}
                                </div>
                                @endif
                            </div>

                            <div class="statement">声明：以上方案内容仅代表作者个人立场和观点以供参考，不代表本站的任何立场。<br>方案内容可能跟实时数据有出入，请理性参考。</div>
                        </div>
                    </div>
                    <div class="aio-layout-right">
                        <div class="aio-layout-box aio-padd-vh2 card-list">
                            <h2 class="icon-trophy">该分析师近期战绩</h2>
                            <div class="record card-item">
                                <div class="other" id="trend">
                                    <dl class="trend">
                                        @for($i = 0; $i < min($plan->expert->win_streak, 10); $i++)
                                        <dd class="red">赢</dd>
                                        @endfor
                                    </dl>
                                </div>
                            </div>
                        </div>

                        <div class="aio-layout-box aio-padd-vh2">
                            <h2 class="icon-trophy">该分析师其他推荐方案</h2>
                            <div class="card-wrap">
                                <ul class="card-list" id="news">
                                    @forelse($otherPlans as $otherPlan)
                                    <li class="card-item" data-status="{{ $otherPlan->status ?? '未完场' }}">
                                        <a href="{{ route('plan.show', $otherPlan) }}" target="_blank">
                                            <div class="scheme-content">
                                                <p class="desc ellipsis">{{ $otherPlan->match_name }} {{ $otherPlan->home_team }} VS {{ $otherPlan->away_team }}</p>
                                                <h4 class="title ellipsis">
                                                    <span class="app-tag plain">{{ $otherPlan->predict_type }}</span>
                                                    {{ $otherPlan->home_team }} VS {{ $otherPlan->away_team }}
                                                </h4>
                                                <div class="actions">
                                                    <span class="label">
                                                        <em>{{ $otherPlan->match_name }}</em>
                                                    </span>
                                                    <span class="after-time">{{ $otherPlan->created_at->diffForHumans() }}</span>
                                                </div>
                                            </div>
                                            <i class="match-status" data-status="{{ $otherPlan->status ?? '未完场' }}"></i>
                                        </a>
                                    </li>
                                    @empty
                                    <li class="card-item" style="text-align:center;padding:40px;color:#999;">暂无其他方案</li>
                                    @endforelse
                                </ul>
                                <a href="{{ route('expert.profile', $plan->expert) }}" class="more-btn" style="display: block;" target="_blank">查看更多方案 &gt;</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
@endsection

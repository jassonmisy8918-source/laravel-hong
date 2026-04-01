@forelse($plans as $plan)
<li class="item">
    <a class="top" href="{{ route('expert.profile', $plan->expert) }}" target="_blank">
        <div class="avatar"
            style="background-image:url({{ $plan->expert->avatar ? asset('storage/'.$plan->expert->avatar) : '' }})"
            data-dot="2">
        </div>
        <div class="author-content">
            <h4 class="name ellipsis">{{ $plan->expert->name }}</h4>
            <div class="recent" data-aio-model="recent">
                @if($plan->expert->win_streak > 0)<span class="app-tag light red">{{ $plan->expert->win_streak }}连红</span>@endif
                <span class="app-tag light blue">{{ $plan->expert->total_hits }}中{{ $plan->expert->total_plans }}</span>
            </div>
            <div class="tags goodat" data-aio-model="goodat">
                @if($plan->expert->expertise)
                    @foreach(explode(',', $plan->expert->expertise) as $tag)
                    <span class="app-tag dark">{{ trim($tag) }}</span>
                    @endforeach
                @endif
                @if($plan->expert->predict_type)
                <span class="app-tag dark">{{ $plan->expert->predict_type }}</span>
                @endif
            </div>
        </div>
        <div class="tail tails"><span
                class="rate-column"><em>{{ intval($plan->expert->hit_rate) }}%</em>命中率</span></div>
    </a>
    <div class="bottom-box" data-vis-count="3">
        <a class="bottom" href="{{ route('plan.show', $plan) }}" target="_blank">
            <div class="content">
                <p class="desc ellipsis">{{ $plan->match_name }} {{ $plan->home_team }} VS {{ $plan->away_team }}</p>
                <h3 class="title ellipsis" data-classify="{{ $plan->predict_type }}"><span
                        class="time">{{ $plan->created_at->diffForHumans() }}</span> {{ $plan->title }}</h3>
            </div>
            <div class="tail">
                <div class="left"><span class="match-1">{{ $plan->match_name }}</span><span>免费</span></div>
            </div>
        </a>
    </div>
</li>
@empty
<li class="item" style="text-align:center;padding:40px;color:#999;">暂无方案</li>
@endforelse

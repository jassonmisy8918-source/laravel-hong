@foreach($ranking as $i => $expert)
<li class="author-items" data-pm="{{ $i + 1 }}">
    <a class="user-link" data-rank="{{ $i + 1 }}" href="{{ route('expert.profile', $expert) }}">
        <div class="avatar"
            style="background-image: url({{ $expert->avatar ? asset('storage/'.$expert->avatar) : '' }})">
        </div>
        <div class="user-info">
            <div class="username rank-tx">
                <span class="name">{{ $expert->name }}</span>
            </div>
            <div data-show="true" class="block-group">
                @if($expert->win_streak > 0)
                <span data-show="true" class="block lastwin">{{ $expert->win_streak }}连红</span>
                @endif
                <span class="block count">{{ $expert->total_hits }}中{{ $expert->total_plans }}</span>
            </div>
            <div class="goodat">
                @if($expert->expertise)
                    @foreach(explode(',', $expert->expertise) as $tag)
                    <span class="tag-item">{{ trim($tag) }}</span>
                    @endforeach
                @endif
            </div>
        </div>
        <div class="">
            <div class="total rank-tx"></div>
            <div class="mzl rank-tx"><em>{{ $expert->total_hits }}</em>中<em>{{ $expert->total_plans }}</em></div>
        </div>
    </a>
</li>
@endforeach

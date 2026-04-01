@extends('layouts.front')

@section('title', '推荐方案')

@push('styles')
<link rel="stylesheet" href="/files/app.cqty.project.css">
@endpush

@push('head-scripts')
<script type="text/javascript" async="" charset="utf-8" src="/files/c.js"></script>
<script src="/files/hm.js"></script>
@endpush

@section('content')


        <div class="aio-sys-body">
            <div class="aio-space-h"></div>
            <div class="aio-layout aio-layout-auto aio-sys-render">
                <div class="aio-layout-project ai-dom-uuid" id="DOM-AI-PAGE-b1d56420-26ee-11f1-8c7c-237ce9141c1d"
                    data-ai-client="*id">
                    <div class="aio-padd-v app-match-scroll">
                       
                    </div>
                    <div class="ai-case ai-case-football">
                        <h3 class="case-title icon-football aio-bigpipe-show">足球方案</h3>
                        <div class="case-container case-football clearfix">
                            <div class="case-container-left case-common aio-bigpipe-load">
                                <div class="recommend-tabs">
                                    <ul class="scheme_nav" data-sportid="1">
                                        <li class="item active"><span data-action="2">推荐</span></li>
                                        <li class="item"><span data-action="1">最新</span></li>
                                        <li class="item"><span data-action="3">免费</span></li>
                                        <li class="item"><span data-action="4">热门</span></li>
                                    </ul>
                                </div>
                                <div class="recommend-tabs-content content-list">
                                    <ul class="recommend-list aio-card-container case-list clearfix" id="recommend1">
                                        @include('partials.plan-card', ['plans' => $footballPlans])
                                    </ul>
                                </div>
                            </div>
                            <div class="aio-recommend case-container-right case-common aio-bigpipe-load">
                                <div class="ranking-top bg-hua">
                                    <p>排行榜</p>
                                </div>
                                <ul class="nav-list aio-widget-panel zq-ranking" id="zq_ranking">
                                    <li class="aio-on">
                                        <div class="title">推荐</div>
                                        <div class="aio-box aio-bar aio-padd-fr content-list">
                                            <ul class="userlist" data-type="推荐排行榜">
                                                @include('partials.ranking-list', ['ranking' => $footballRanking])
                                            </ul>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="title">命中</div>
                                        <div class="aio-box aio-bar aio-padd-fr content-list">
                                            <ul class="userlist" data-type="命中排行榜">
                                                @include('partials.ranking-list', ['ranking' => $footballHitRanking])
                                            </ul>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="title">连红</div>
                                        <div class="aio-box aio-bar aio-padd-fr content-list">
                                            <ul class="userlist" data-type="连红排行榜">
                                                @include('partials.ranking-list', ['ranking' => $footballStreakRanking])
                                            </ul>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="aio-only-pc aio-data-ads app-expert-topad" data-ad-ids="10" data-ad-mode="old">
                        <div class="aio-widget-scroll-big aio-layout aio-layout-box">
                            <ul class="aio-items aio-items-banner">
                                <li class="aio-on">
                                    <div class="aio-panel"><a class="aio-box z0h5link" data-aio-js="true" rel="nofollow"
                                            target="_blank" href="https://www.cqty.com/">
                                            <div class="aio-img"><img class="aio-img-big"
                                                    src="/files/3da9ff75fe491efc_big_34df7dd04ef210b4.png" alt="">
                                            </div>
                                        </a></div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="ai-case ai-case-basketball">
                        <h3 class="case-title icon-basketball aio-bigpipe-show">篮球方案</h3>
                        <div class="case-container case-basketball clearfix">
                            <div class="case-container-left case-common aio-bigpipe-load">
                                <div class="recommend-tabs">
                                    <ul class="scheme_nav" data-sportid="2">
                                        <li class="item active"><span data-action="2">推荐</span></li>
                                        <li class="item"><span data-action="1">最新</span></li>
                                        <li class="item"><span data-action="3">免费</span></li>
                                        <li class="item"><span data-action="4">热门</span></li>
                                    </ul>
                                </div>
                                <div class="recommend-tabs-content content-list">
                                    <ul class="recommend-list aio-card-container case-list clearfix" id="lqRecommend1">
                                        @include('partials.plan-card', ['plans' => $basketballPlans])
                                    </ul>
                                </div>
                            </div>
                            <div class="aio-recommend case-container-right case-common aio-bigpipe-load">
                                <div class="ranking-top bg-hua">
                                    <p>排行榜</p>
                                </div>
                                <ul class="nav-list aio-widget-panel zq-ranking" id="lq_ranking">
                                    <li class="aio-on">
                                        <div class="title">推荐</div>
                                        <div class="aio-box aio-bar aio-padd-fr content-list">
                                            <ul class="userlist" data-type="推荐排行榜">
                                                @include('partials.ranking-list', ['ranking' => $basketballRanking])
                                            </ul>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="title">命中</div>
                                        <div class="aio-box aio-bar aio-padd-fr content-list">
                                            <ul class="userlist" data-type="命中排行榜">
                                                @include('partials.ranking-list', ['ranking' => $basketballHitRanking])
                                            </ul>
                                        </div>
                                    </li>                                    
                                    <li>
                                        <div class="title">连红</div>
                                        <div class="aio-box aio-bar aio-padd-fr content-list">
                                            <ul class="userlist" data-type="连红排行榜">
                                                @include('partials.ranking-list', ['ranking' => $basketballStreakRanking])
                                            </ul>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="aio-space-h"></div>
                </div>
            </div>
        </div>
@endsection

@push('scripts')
<script type="text/javascript">
// Tab 切换逻辑
$(function() {
    $('.scheme_nav').on('click', '.item', function() {
        var $item = $(this);
        $item.addClass('active').siblings().removeClass('active');

        var choice = $item.find('span').attr('data-action');
        var sportId = $item.closest('ul').attr('data-sportid');
        var $container = $item.closest('.case-common').find('.recommend-list');

        // 显示 loading
        $container.html('<div class="loading loading-wrapper" style="text-align:center;padding:40px;color:#999;">加载中...</div>');

        $.ajax({
            url: '/api/plans',
            method: 'GET',
            data: { choice: choice, sportId: sportId },
            success: function(res) {
                if (res.html) {
                    $container.html(res.html);
                }
            },
            error: function() {
                $container.html('<li class="item" style="text-align:center;padding:40px;color:#999;">加载失败，请重试</li>');
            }
        });
    });

    // 排行榜 Tab 切换
    $('.zq-ranking > li > .title').on('click', function() {
        var $li = $(this).parent();
        $li.addClass('aio-on').siblings().removeClass('aio-on');
    });
});
</script>
<div class="assist">
    <div class="assist-content aio-layout-box">
        <div class="assist-top">
            <h1 class="title">出奇助手</h1>
            <i class="close"></i>
        </div>
        <div class="tabs-header hide">
            <ul class="tablist">
                <li class="a0item">解读</li>
                <li class="a0item">问答</li>
            </ul>
        </div>
        <div class="assist-chat">
            <div class="swiper-box" id="eventAnalyse">
                <div class="swiper-header">以下是<span>出奇助手</span>对本场比赛的解读，点击快速查看</div>
                <div class="swiper swiper-match" id="swiperMatch">
                    <div class="swiper-wrapper"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
            <div class="swiper-box" id="faq">
                <div class="swiper-header">以下是<span></span>的常见问题，点击快速提问</div>
                <div class="swiper swiper-base">
                    <div class="swiper-wrapper"></div>
                    <div class="swiper-pagination"></div>
                </div>
            </div>
        </div>
        <div class="assist-submit-bar">
            <div class="submit-tip">自由提问由<span>DeepSeek</span>处理并完成回答，次数会在每天12点重置，点击常用问题不扣次数。</div>
            <div class="submit-box">
                <div class="input-box">
                    <textarea rows="1" placeholder="今天自由提问还剩0次" class="input-text"></textarea>
                </div>
                <button type="button" class="submit-btn">发送</button>
            </div>
        </div>
        <a href="https://user.chuqi.com/setting/service/" target="_blank" class="btn-feedback">意见反馈</a>
    </div>
</div>
@endpush
<?php

namespace App\Http\Controllers;

use App\Models\Expert;
use App\Models\Plan;

class HomeController extends Controller
{
    public function index()
    {
        // 足球方案
        $footballPlans = Plan::with('expert')
            ->where('sport_type', 1)
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        // 篮球方案
        $basketballPlans = Plan::with('expert')
            ->where('sport_type', 2)
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        // 排行榜 - 推荐（按 rank 排序）
        $footballRanking = Expert::where('sport_type', 1)
            ->where('is_active', true)
            ->orderBy('rank', 'desc')
            ->take(6)
            ->get();
        // 排行榜 - 命中（按命中率排序）
        $footballHitRanking = Expert::where('sport_type', 1)
            ->where('is_active', true)
            ->orderBy('hit_rate', 'desc')
            ->take(6)
            ->get();
        // 排行榜 - 连红（按连红数排序）
        $footballStreakRanking = Expert::where('sport_type', 1)
            ->where('is_active', true)
            ->orderBy('win_streak', 'desc')
            ->take(6)
            ->get();

        $basketballRanking = Expert::where('sport_type', 2)
            ->where('is_active', true)
            ->orderBy('rank', 'desc')
            ->take(6)
            ->get();
        $basketballHitRanking = Expert::where('sport_type', 2)
            ->where('is_active', true)
            ->orderBy('hit_rate', 'desc')
            ->take(6)
            ->get();
        $basketballStreakRanking = Expert::where('sport_type', 2)
            ->where('is_active', true)
            ->orderBy('win_streak', 'desc')
            ->take(6)
            ->get();

        return view('welcome', compact(
            'footballPlans', 'basketballPlans',
            'footballRanking', 'footballHitRanking', 'footballStreakRanking',
            'basketballRanking', 'basketballHitRanking', 'basketballStreakRanking'
        ));
    }

    public function expertProfile(Expert $expert)
    {
        $latestPlans = Plan::where('expert_id', $expert->id)
            ->where('is_active', true)
            ->latest()
            ->take(3)
            ->get();

        $historyPlans = Plan::where('expert_id', $expert->id)
            ->where('is_active', true)
            ->latest()
            ->skip(3)
            ->take(6)
            ->get();

        $totalPlansCount = Plan::where('expert_id', $expert->id)->count();

        // 所有方案（用于统计）
        $allPlans = Plan::where('expert_id', $expert->id)
            ->where('is_active', true)
            ->latest()
            ->get();

        // 近5场命中率折线数据
        $recent5 = $allPlans->take(5);
        $recentHitRates = [];
        $cumHits = 0;
        $cumTotal = 0;
        foreach ($recent5 as $i => $plan) {
            $cumTotal++;
            if ($plan->status == 1) $cumHits++;
            $recentHitRates[] = $cumTotal > 0 ? round($cumHits / $cumTotal * 100) : 0;
        }

        // 近15场走势数据（红/黑）
        $recent15 = $allPlans->take(15);
        $trendData = [];
        foreach ($recent15 as $plan) {
            // 1=红, 2=黑, 0=走(未开始当走处理)
            $trendData[] = $plan->status;
        }
        $redCount = collect($trendData)->filter(fn($s) => $s == 1)->count();
        $blackCount = collect($trendData)->filter(fn($s) => $s == 2)->count();
        $drawCount = collect($trendData)->filter(fn($s) => $s == 0)->count();
        $trendTotal = count($trendData);

        // 联赛统计
        $leagueStats = $allPlans->groupBy('match_name')->map(function ($plans, $league) {
            $total = $plans->count();
            $hits = $plans->where('status', 1)->count();
            $rate = $total > 0 ? round($hits / $total * 100) : 0;
            return ['league' => $league, 'total' => $total, 'hits' => $hits, 'rate' => $rate];
        })->sortByDesc('rate')->take(5)->values();

        // 类型统计
        $typeStats = $allPlans->groupBy('predict_type')->map(function ($plans, $type) {
            $total = $plans->count();
            $hits = $plans->where('status', 1)->count();
            $rate = $total > 0 ? round($hits / $total * 100) : 0;
            return ['type' => $type, 'total' => $total, 'hits' => $hits, 'rate' => $rate];
        })->sortByDesc('rate')->values();

        return view('expert.profile', compact(
            'expert', 'latestPlans', 'historyPlans', 'totalPlansCount',
            'recentHitRates', 'trendData', 'redCount', 'blackCount', 'drawCount', 'trendTotal',
            'leagueStats', 'typeStats'
        ));
    }

    /**
     * Tab 切换 AJAX 接口
     * choice: 1=最新, 2=推荐, 3=免费, 4=热门(按命中率)
     */
    public function filterPlans()
    {
        $choice = request('choice', 2);
        $sportId = request('sportId', 1);

        $query = Plan::with('expert')
            ->where('sport_type', $sportId)
            ->where('is_active', true);

        switch ($choice) {
            case 1: // 最新
                $query->latest('created_at');
                break;
            case 2: // 推荐（按专家 rank 排序）
                $query->orderByDesc(
                    Expert::select('rank')
                        ->whereColumn('experts.id', 'plans.expert_id')
                        ->limit(1)
                );
                break;
            case 3: // 免费
                $query->latest('created_at');
                break;
            case 4: // 热门（按专家命中率排序）
                $query->orderByDesc(
                    Expert::select('hit_rate')
                        ->whereColumn('experts.id', 'plans.expert_id')
                        ->limit(1)
                );
                break;
            default:
                $query->latest();
        }

        $plans = $query->take(6)->get();

        return response()->json([
            'html' => view('partials.plan-card', ['plans' => $plans])->render()
        ]);
    }

    public function planShow(Plan $plan)
    {
        $plan->load('expert');

        $otherPlans = Plan::with('expert')
            ->where('expert_id', $plan->expert_id)
            ->where('id', '!=', $plan->id)
            ->where('is_active', true)
            ->latest()
            ->take(4)
            ->get();

        return view('plan.show', compact('plan', 'otherPlans'));
    }
}

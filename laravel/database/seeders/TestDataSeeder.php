<?php

namespace Database\Seeders;

use App\Models\Expert;
use App\Models\Plan;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        // ============================
        // 足球专家 (5位)
        // ============================
        $footballExperts = [
            [
                'name' => '老周说球',
                'sport_type' => 1,
                'win_streak' => 8,
                'total_hits' => 156,
                'total_plans' => 200,
                'hit_rate' => 78.00,
                'expertise' => '英超 82%, 西甲 75%',
                'predict_type' => '让球',
                'rank' => 95,
                'is_active' => true,
            ],
            [
                'name' => '张三疯狂足彩',
                'sport_type' => 1,
                'win_streak' => 5,
                'total_hits' => 130,
                'total_plans' => 180,
                'hit_rate' => 72.22,
                'expertise' => '意甲 79%, 德甲 70%',
                'predict_type' => '大小球',
                'rank' => 88,
                'is_active' => true,
            ],
            [
                'name' => '欧洲足球通',
                'sport_type' => 1,
                'win_streak' => 12,
                'total_hits' => 210,
                'total_plans' => 260,
                'hit_rate' => 80.77,
                'expertise' => '欧冠 85%, 法甲 72%',
                'predict_type' => '胜平负',
                'rank' => 98,
                'is_active' => true,
            ],
            [
                'name' => '铁杆球迷阿强',
                'sport_type' => 1,
                'win_streak' => 3,
                'total_hits' => 95,
                'total_plans' => 140,
                'hit_rate' => 67.86,
                'expertise' => '中超 80%, 英超 65%',
                'predict_type' => '让球',
                'rank' => 72,
                'is_active' => true,
            ],
            [
                'name' => '数据帝小李',
                'sport_type' => 1,
                'win_streak' => 6,
                'total_hits' => 175,
                'total_plans' => 230,
                'hit_rate' => 76.09,
                'expertise' => '西甲 78%, 德甲 74%',
                'predict_type' => '大小球',
                'rank' => 85,
                'is_active' => true,
            ],
        ];

        // ============================
        // 篮球专家 (5位)
        // ============================
        $basketballExperts = [
            [
                'name' => 'NBA老司机',
                'sport_type' => 2,
                'win_streak' => 10,
                'total_hits' => 190,
                'total_plans' => 240,
                'hit_rate' => 79.17,
                'expertise' => '西部赛区 83%, 东部赛区 76%',
                'predict_type' => '让分',
                'rank' => 96,
                'is_active' => true,
            ],
            [
                'name' => '篮球小王子',
                'sport_type' => 2,
                'win_streak' => 7,
                'total_hits' => 145,
                'total_plans' => 195,
                'hit_rate' => 74.36,
                'expertise' => 'CBA 80%, NBA 71%',
                'predict_type' => '大小分',
                'rank' => 90,
                'is_active' => true,
            ],
            [
                'name' => '勇士铁粉老陈',
                'sport_type' => 2,
                'win_streak' => 4,
                'total_hits' => 110,
                'total_plans' => 155,
                'hit_rate' => 70.97,
                'expertise' => 'NBA西部 78%, 季后赛 73%',
                'predict_type' => '让分',
                'rank' => 80,
                'is_active' => true,
            ],
            [
                'name' => '数据篮球王',
                'sport_type' => 2,
                'win_streak' => 9,
                'total_hits' => 168,
                'total_plans' => 210,
                'hit_rate' => 80.00,
                'expertise' => 'NBA 82%, 欧篮 75%',
                'predict_type' => '大小分',
                'rank' => 93,
                'is_active' => true,
            ],
            [
                'name' => 'CBA分析师阿飞',
                'sport_type' => 2,
                'win_streak' => 2,
                'total_hits' => 88,
                'total_plans' => 130,
                'hit_rate' => 67.69,
                'expertise' => 'CBA 85%, WCBA 60%',
                'predict_type' => '让分',
                'rank' => 70,
                'is_active' => true,
            ],
        ];

        // 创建专家
        $createdExperts = [];
        foreach (array_merge($footballExperts, $basketballExperts) as $expertData) {
            $createdExperts[] = Expert::create($expertData);
        }

        // ============================
        // 足球方案数据 (25条)
        // ============================
        $footballPlans = [
            ['title' => '英超焦点：曼城vs阿森纳 大战一触即发', 'match_name' => '英超', 'home_team' => '曼城', 'away_team' => '阿森纳', 'predict_type' => '让球', 'handicap' => '-1球', 'status' => 1],
            ['title' => '西甲前瞻：皇马主场迎战巴萨', 'match_name' => '西甲', 'home_team' => '皇马', 'away_team' => '巴塞罗那', 'predict_type' => '胜平负', 'handicap' => null, 'status' => 1],
            ['title' => '意甲分析：国际米兰vs尤文图斯 意大利德比', 'match_name' => '意甲', 'home_team' => '国际米兰', 'away_team' => '尤文图斯', 'predict_type' => '大小球', 'handicap' => '2.5球', 'status' => 0],
            ['title' => '德甲推荐：拜仁慕尼黑主场强势出击', 'match_name' => '德甲', 'home_team' => '拜仁慕尼黑', 'away_team' => '多特蒙德', 'predict_type' => '让球', 'handicap' => '-1.5球', 'status' => 1],
            ['title' => '法甲重头戏：巴黎圣日耳曼vs马赛', 'match_name' => '法甲', 'home_team' => '巴黎圣日耳曼', 'away_team' => '马赛', 'predict_type' => '胜平负', 'handicap' => null, 'status' => 2],
            ['title' => '欧冠1/4决赛：利物浦vs拜仁 强强对话', 'match_name' => '欧冠', 'home_team' => '利物浦', 'away_team' => '拜仁慕尼黑', 'predict_type' => '让球', 'handicap' => '-0.5球', 'status' => 1],
            ['title' => '英超保级战：伯恩利vs谢菲联 生死大战', 'match_name' => '英超', 'home_team' => '伯恩利', 'away_team' => '谢菲联', 'predict_type' => '大小球', 'handicap' => '2球', 'status' => 0],
            ['title' => '西甲推荐：马竞主场硬撼皇家社会', 'match_name' => '西甲', 'home_team' => '马德里竞技', 'away_team' => '皇家社会', 'predict_type' => '让球', 'handicap' => '-0.5球', 'status' => 1],
            ['title' => '中超焦点：上海海港vs北京国安 京沪大战', 'match_name' => '中超', 'home_team' => '上海海港', 'away_team' => '北京国安', 'predict_type' => '胜平负', 'handicap' => null, 'status' => 1],
            ['title' => '英超分析：切尔西vs热刺 伦敦德比', 'match_name' => '英超', 'home_team' => '切尔西', 'away_team' => '热刺', 'predict_type' => '大小球', 'handicap' => '2.5球', 'status' => 2],
            ['title' => '意甲推荐：AC米兰vs那不勒斯', 'match_name' => '意甲', 'home_team' => 'AC米兰', 'away_team' => '那不勒斯', 'predict_type' => '让球', 'handicap' => '+0.5球', 'status' => 0],
            ['title' => '德甲前瞻：勒沃库森vs莱比锡红牛', 'match_name' => '德甲', 'home_team' => '勒沃库森', 'away_team' => '莱比锡红牛', 'predict_type' => '大小球', 'handicap' => '3球', 'status' => 1],
            ['title' => '欧联杯：罗马vs塞维利亚', 'match_name' => '欧联杯', 'home_team' => '罗马', 'away_team' => '塞维利亚', 'predict_type' => '胜平负', 'handicap' => null, 'status' => 1],
            ['title' => '英超争冠：曼联vs纽卡斯尔', 'match_name' => '英超', 'home_team' => '曼联', 'away_team' => '纽卡斯尔', 'predict_type' => '让球', 'handicap' => '-0.5球', 'status' => 0],
            ['title' => '西甲保级：格拉纳达vs塞尔塔', 'match_name' => '西甲', 'home_team' => '格拉纳达', 'away_team' => '塞尔塔', 'predict_type' => '大小球', 'handicap' => '2球', 'status' => 2],
            ['title' => '法甲分析：里昂vs摩纳哥 争四关键战', 'match_name' => '法甲', 'home_team' => '里昂', 'away_team' => '摩纳哥', 'predict_type' => '让球', 'handicap' => '-0.5球', 'status' => 1],
            ['title' => '欧冠小组赛：曼城vs皇马 巅峰对决', 'match_name' => '欧冠', 'home_team' => '曼城', 'away_team' => '皇马', 'predict_type' => '大小球', 'handicap' => '3球', 'status' => 0],
            ['title' => '英超推荐：阿斯顿维拉vs西汉姆联', 'match_name' => '英超', 'home_team' => '阿斯顿维拉', 'away_team' => '西汉姆联', 'predict_type' => '胜平负', 'handicap' => null, 'status' => 1],
            ['title' => '中超分析：广州队vs山东泰山', 'match_name' => '中超', 'home_team' => '广州队', 'away_team' => '山东泰山', 'predict_type' => '让球', 'handicap' => '+1球', 'status' => 2],
            ['title' => '意甲前瞻：拉齐奥vs佛罗伦萨', 'match_name' => '意甲', 'home_team' => '拉齐奥', 'away_team' => '佛罗伦萨', 'predict_type' => '大小球', 'handicap' => '2.5球', 'status' => 1],
            ['title' => '德甲推荐：法兰克福vs沃尔夫斯堡', 'match_name' => '德甲', 'home_team' => '法兰克福', 'away_team' => '沃尔夫斯堡', 'predict_type' => '胜平负', 'handicap' => null, 'status' => 0],
            ['title' => '英超分析：布莱顿vs水晶宫', 'match_name' => '英超', 'home_team' => '布莱顿', 'away_team' => '水晶宫', 'predict_type' => '让球', 'handicap' => '-0.5球', 'status' => 1],
            ['title' => '西甲推荐：比利亚雷亚尔vs贝蒂斯', 'match_name' => '西甲', 'home_team' => '比利亚雷亚尔', 'away_team' => '皇家贝蒂斯', 'predict_type' => '大小球', 'handicap' => '2.5球', 'status' => 1],
            ['title' => '法甲推荐：尼斯vs朗斯', 'match_name' => '法甲', 'home_team' => '尼斯', 'away_team' => '朗斯', 'predict_type' => '让球', 'handicap' => '-0.5球', 'status' => 2],
            ['title' => '中超前瞻：武汉三镇vs成都蓉城', 'match_name' => '中超', 'home_team' => '武汉三镇', 'away_team' => '成都蓉城', 'predict_type' => '胜平负', 'handicap' => null, 'status' => 0],
        ];

        // ============================
        // 篮球方案数据 (20条)
        // ============================
        $basketballPlans = [
            ['title' => 'NBA焦点：湖人vs凯尔特人 宿命之战', 'match_name' => 'NBA', 'home_team' => '洛杉矶湖人', 'away_team' => '波士顿凯尔特人', 'predict_type' => '让分', 'handicap' => '-3.5分', 'status' => 1],
            ['title' => 'NBA推荐：勇士vs掘金 西部巅峰', 'match_name' => 'NBA', 'home_team' => '金州勇士', 'away_team' => '丹佛掘金', 'predict_type' => '大小分', 'handicap' => '225.5分', 'status' => 1],
            ['title' => 'CBA分析：广东宏远vs辽宁飞豹', 'match_name' => 'CBA', 'home_team' => '广东宏远', 'away_team' => '辽宁飞豹', 'predict_type' => '让分', 'handicap' => '-5.5分', 'status' => 0],
            ['title' => 'NBA前瞻：雄鹿vs76人 东部焦点', 'match_name' => 'NBA', 'home_team' => '密尔沃基雄鹿', 'away_team' => '费城76人', 'predict_type' => '让分', 'handicap' => '-2.5分', 'status' => 1],
            ['title' => 'NBA推荐：太阳vs独行侠 攻防大战', 'match_name' => 'NBA', 'home_team' => '菲尼克斯太阳', 'away_team' => '达拉斯独行侠', 'predict_type' => '大小分', 'handicap' => '230.5分', 'status' => 2],
            ['title' => 'CBA推荐：浙江广厦vs新疆伊力特', 'match_name' => 'CBA', 'home_team' => '浙江广厦', 'away_team' => '新疆伊力特', 'predict_type' => '让分', 'handicap' => '-4.5分', 'status' => 1],
            ['title' => 'NBA分析：快船vs国王 太平洋对决', 'match_name' => 'NBA', 'home_team' => '洛杉矶快船', 'away_team' => '萨克拉门托国王', 'predict_type' => '大小分', 'handicap' => '222.5分', 'status' => 0],
            ['title' => 'NBA推荐：热火vs尼克斯 东部对抗', 'match_name' => 'NBA', 'home_team' => '迈阿密热火', 'away_team' => '纽约尼克斯', 'predict_type' => '让分', 'handicap' => '-1.5分', 'status' => 1],
            ['title' => 'CBA分析：北京首钢vs上海久事', 'match_name' => 'CBA', 'home_team' => '北京首钢', 'away_team' => '上海久事', 'predict_type' => '让分', 'handicap' => '-3.5分', 'status' => 1],
            ['title' => 'NBA前瞻：灰熊vs鹈鹕 新势力之争', 'match_name' => 'NBA', 'home_team' => '孟菲斯灰熊', 'away_team' => '新奥尔良鹈鹕', 'predict_type' => '大小分', 'handicap' => '228.5分', 'status' => 2],
            ['title' => 'NBA推荐：骑士vs猛龙 东北区对决', 'match_name' => 'NBA', 'home_team' => '克利夫兰骑士', 'away_team' => '多伦多猛龙', 'predict_type' => '让分', 'handicap' => '-6.5分', 'status' => 1],
            ['title' => 'CBA推荐：山东高速vs四川蓝鲸', 'match_name' => 'CBA', 'home_team' => '山东高速', 'away_team' => '四川蓝鲸', 'predict_type' => '大小分', 'handicap' => '210.5分', 'status' => 0],
            ['title' => 'NBA分析：凯尔特人vs雄鹿 天王山之战', 'match_name' => 'NBA', 'home_team' => '波士顿凯尔特人', 'away_team' => '密尔沃基雄鹿', 'predict_type' => '让分', 'handicap' => '-4.5分', 'status' => 1],
            ['title' => 'NBA推荐：掘金vs森林狼 西北区焦点', 'match_name' => 'NBA', 'home_team' => '丹佛掘金', 'away_team' => '明尼苏达森林狼', 'predict_type' => '大小分', 'handicap' => '218.5分', 'status' => 1],
            ['title' => 'CBA前瞻：深圳马可波罗vs广州龙狮', 'match_name' => 'CBA', 'home_team' => '深圳马可波罗', 'away_team' => '广州龙狮', 'predict_type' => '让分', 'handicap' => '-7.5分', 'status' => 0],
            ['title' => 'NBA推荐：步行者vs老鹰 东南区激战', 'match_name' => 'NBA', 'home_team' => '印第安纳步行者', 'away_team' => '亚特兰大老鹰', 'predict_type' => '让分', 'handicap' => '-2.5分', 'status' => 2],
            ['title' => 'NBA分析：开拓者vs爵士 季后赛卡位', 'match_name' => 'NBA', 'home_team' => '波特兰开拓者', 'away_team' => '犹他爵士', 'predict_type' => '大小分', 'handicap' => '215.5分', 'status' => 1],
            ['title' => 'CBA推荐：吉林东北虎vs青岛国信', 'match_name' => 'CBA', 'home_team' => '吉林东北虎', 'away_team' => '青岛国信', 'predict_type' => '让分', 'handicap' => '-2.5分', 'status' => 1],
            ['title' => 'NBA前瞻：马刺vs火箭 德州德比', 'match_name' => 'NBA', 'home_team' => '圣安东尼奥马刺', 'away_team' => '休斯顿火箭', 'predict_type' => '大小分', 'handicap' => '220.5分', 'status' => 0],
            ['title' => 'NBA推荐：魔术vs公牛 潜力股对决', 'match_name' => 'NBA', 'home_team' => '奥兰多魔术', 'away_team' => '芝加哥公牛', 'predict_type' => '让分', 'handicap' => '-1.5分', 'status' => 1],
        ];

        // 方案内容模板
        $contentTemplates = [
            "综合分析两队近期表现，主队近5场比赛取得4胜1平的出色战绩，球队整体状态保持在较高水平。客队方面，近期表现起伏不定，客场战绩尤其不理想。从历史交锋来看，主队在主场占据明显优势。\n\n核心要点：\n1. 主队主力阵容完整，无重要伤停\n2. 客队核心球员存在伤病隐患\n3. 主队近期攻击力爆棚，场均进球2.1个\n\n推荐理由：综合以上分析，看好主队本场取胜。",
            "本场比赛两支实力接近的球队交锋，比赛悬念较大。从技术统计来看，主队控球率和射门效率都优于客队，但客队防守端表现稳健，失球数在联赛中名列前茅。\n\n数据分析：\n1. 主队场均控球率62%\n2. 客队场均失球仅0.8个\n3. 两队近5次交手主队2胜1平2负\n\n推荐理由：预计本场比赛会是一场胶着战，看好小球。",
            "这场比赛可以说是本轮联赛最值得关注的焦点战役。两队目前积分相近，都在为争夺更好的联赛排名而战。主队在主场拥有强大的气场，球迷的支持是他们最大的后盾。\n\n关键数据：\n1. 主队主场胜率高达75%\n2. 客队客场仅赢了30%的比赛\n3. 裁判因素对主队有利\n\n推荐理由：主队主场强势，看好主胜。",
            "从赔率走势来看，本场主队的胜赔持续走低，市场对主队信心十足。结合球队近期战绩和人员配置，主队确实具备在本场比赛中取胜的实力和条件。\n\n盘口分析：\n1. 初盘主让-0.5，现盘升至-1\n2. 大小球初盘2.5，走势稳定\n3. 欧赔主流公司一致看好主队\n\n推荐理由：跟随市场主流意见，看好主队让球。",
            "本场比赛属于典型的强弱分明格局。排名靠前的球队近期势头正猛，连续多场不败，而排名靠后的球队则深陷保级泥潭。从实力对比和心态层面分析，强队占据全面优势。\n\n形势分析：\n1. 强队近10场8胜2平保持不败\n2. 弱队近5场仅1胜\n3. 双方历史交锋强队占据绝对优势\n\n推荐理由：实力差距明显，看好强队大胜。",
        ];

        $now = Carbon::now();

        // 插入足球方案，随机分配给足球专家 (expertId 0-4)
        foreach ($footballPlans as $i => $planData) {
            $expertIndex = $i % 5; // 循环分配给5个足球专家
            $matchTime = $now->copy()->addDays(rand(-7, 14))->setHour(rand(18, 22))->setMinute(rand(0, 3) * 15);

            Plan::create([
                'expert_id' => $createdExperts[$expertIndex]->id,
                'sport_type' => 1,
                'title' => $planData['title'],
                'match_name' => $planData['match_name'],
                'match_time' => $matchTime,
                'home_team' => $planData['home_team'],
                'away_team' => $planData['away_team'],
                'content' => $contentTemplates[$i % count($contentTemplates)],
                'predict_type' => $planData['predict_type'],
                'handicap' => $planData['handicap'],
                'status' => $planData['status'],
                'is_active' => true,
            ]);
        }

        // 插入篮球方案，随机分配给篮球专家 (expertId 5-9)
        foreach ($basketballPlans as $i => $planData) {
            $expertIndex = 5 + ($i % 5); // 循环分配给5个篮球专家
            $matchTime = $now->copy()->addDays(rand(-7, 14))->setHour(rand(7, 10))->setMinute(0); // NBA比赛多为北京时间上午

            Plan::create([
                'expert_id' => $createdExperts[$expertIndex]->id,
                'sport_type' => 2,
                'title' => $planData['title'],
                'match_name' => $planData['match_name'],
                'match_time' => $matchTime,
                'home_team' => $planData['home_team'],
                'away_team' => $planData['away_team'],
                'content' => $contentTemplates[$i % count($contentTemplates)],
                'predict_type' => $planData['predict_type'],
                'handicap' => $planData['handicap'],
                'status' => $planData['status'],
                'is_active' => true,
            ]);
        }
    }
}

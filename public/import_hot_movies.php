<?php
/**
 * 心悦搜索 - 直接导入热门影视资源到数据库
 * 项目地址: D:\phpstudy_pro\WWW
 * 使用方法: 通过浏览器访问此文件
 * URL: http://localhost/import_hot_movies.php
 */

// 设置响应头
header('Content-Type: text/plain; charset=utf-8');

// 数据库配置
$host = '127.0.0.1';
$port = '3306';
$dbname = 'xinyue_search';
$username = 'root';
$password = 'Xinyue@2026!db';
$prefix = 'qf_';

// 连接数据库
try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "✓ 数据库连接成功\n\n";
} catch (PDOException $e) {
    die("✗ 数据库连接失败: " . $e->getMessage() . "\n");
}

// 当前时间戳
$now = time();

// 统计数据
$stats = [
    'short' => 0,
    'movie' => 0,
    'tv' => 0,
    'anime' => 0,
    'variety' => 0,
];

// =====================================================
// 【1】最新热门短剧 (source_category_id = 1) - 5部
// =====================================================
$shortDramas = [
    ['title' => '我在八零年代当后妈', 'description' => '年代穿越甜宠短剧', 'content' => '现代女大学生穿越到八十年代，成为三个孩子的后妈，与退伍兵丈夫共同经营家庭的故事。', 'vod_content' => '穿越年代甜宠短剧，全网播放量破10亿'],
    ['title' => '黑莲花上位手册', 'description' => '古装复仇爽剧', 'content' => '女主从卑微庶女一步步逆袭，用智慧和手段斗倒嫡母嫡姐，最终登上皇后之位的复仇爽剧。', 'vod_content' => '古装大女主复仇爽剧，剧情紧凑反转不断'],
    ['title' => '闪婚后傅先生马甲藏不住了', 'description' => '都市甜宠闪婚剧', 'content' => '女主为应付家人与陌生男人闪婚，没想到老公竟是隐藏身份的霸道总裁，马甲一层层被揭开。', 'vod_content' => '都市甜宠闪婚剧，霸总马甲文改编'],
    ['title' => '重生之我在AI世界当大佬', 'description' => '科幻重生逆袭剧', 'content' => '程序员重生到AI爆发的未来世界，凭借前世记忆在人工智能浪潮中成为行业大佬。', 'vod_content' => '科幻重生题材，AI时代逆袭爽文改编'],
    ['title' => '总裁的替身前妻', 'description' => '豪门虐恋短剧', 'content' => '女主因长相酷似总裁亡妻被当成替身，在虐恋中逐渐获得真爱，最终收获幸福。', 'vod_content' => '豪门虐恋经典题材，虐心又甜蜜'],
];

$stmt = $pdo->prepare("INSERT INTO {$prefix}source (title, url, description, content, page_views, is_time, is_user, fid, is_type, code, source_category_id, vod_content, vod_pic, status, is_delete, create_time, update_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

foreach ($shortDramas as $index => $item) {
    $url = 'https://pan.quark.cn/s/short' . str_pad($index + 1, 2, '0', STR_PAD_LEFT);
    $pic = 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/0000000' . $index . '.jpg';
    
    try {
        $stmt->execute([
            $item['title'], $url, $item['description'], $item['content'],
            0, 0, 0, null, 0, null, 1, $item['vod_content'], $pic,
            1, 0, $now, $now
        ]);
        echo "✓ 短剧: {$item['title']}\n";
        $stats['short']++;
    } catch (PDOException $e) {
        echo "✗ 短剧导入失败: {$item['title']} - " . $e->getMessage() . "\n";
    }
}

// =====================================================
// 【2】最新热门电影 (source_category_id = 2) - 5部
// =====================================================
$movies = [
    ['title' => '哪吒之魔童闹海', 'description' => '2025春节档动画电影', 'content' => '哪吒与敖丙在天劫之后重塑肉身，面对新的危机与挑战，国漫巅峰之作。', 'vod_content' => '2025年春节档票房冠军，国漫之光续作'],
    ['title' => '唐探1900', 'description' => '2025春节档悬疑喜剧', 'content' => '唐探系列前传，1900年的唐人街探案故事，王宝强刘昊然再度联手。', 'vod_content' => '唐人街探案系列前传，悬疑喜剧'],
    ['title' => '封神第二部：战火西岐', 'description' => '2025春节档神话史诗', 'content' => '封神三部曲第二部，西岐保卫战打响，众神归位，史诗级神话战争场面。', 'vod_content' => '封神三部曲第二部，史诗神话战争'],
    ['title' => '射雕英雄传：侠之大者', 'description' => '2025春节档武侠巨制', 'content' => '徐克执导金庸武侠巨制，肖战主演郭靖，重现经典武侠世界。', 'vod_content' => '徐克执导金庸武侠巨制，肖战版郭靖'],
    ['title' => '蛟龙行动', 'description' => '2025春节档军事动作', 'content' => '林超贤执导军事动作大片，展现中国海军蛟龙突击队的英勇事迹。', 'vod_content' => '林超贤军事动作大片，海军蛟龙突击队'],
];

foreach ($movies as $index => $item) {
    $url = 'https://pan.quark.cn/s/movie' . str_pad($index + 1, 2, '0', STR_PAD_LEFT);
    $pic = 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/000000' . ($index + 5) . '.jpg';
    
    try {
        $stmt->execute([
            $item['title'], $url, $item['description'], $item['content'],
            0, 0, 0, null, 0, null, 2, $item['vod_content'], $pic,
            1, 0, $now, $now
        ]);
        echo "✓ 电影: {$item['title']}\n";
        $stats['movie']++;
    } catch (PDOException $e) {
        echo "✗ 电影导入失败: {$item['title']} - " . $e->getMessage() . "\n";
    }
}

// =====================================================
// 【3】最新热门电视剧 (source_category_id = 3) - 5部
// =====================================================
$tvShows = [
    ['title' => '国色芳华', 'description' => '2025古装经商大剧', 'content' => '杨紫李现二搭，讲述唐朝牡丹培育与经商传奇，展现女性独立自强精神。', 'vod_content' => '杨紫李现二搭，唐朝经商传奇大剧'],
    ['title' => '白月梵星', 'description' => '2025古装仙侠剧', 'content' => '白鹿敖瑞鹏主演，讲述凡人少女与妖族大神之间的虐恋仙侠故事。', 'vod_content' => '白鹿敖瑞鹏主演，虐恋仙侠大剧'],
    ['title' => '大奉打更人', 'description' => '2024古装探案剧', 'content' => '王鹤棣田曦薇主演，改编自热门小说，讲述打更人许七安破案逆袭的故事。', 'vod_content' => '王鹤棣田曦薇主演，古装探案逆袭剧'],
    ['title' => '猎罪图鉴2', 'description' => '2024悬疑探案剧', 'content' => '檀健次金世佳主演续作，模拟画像师与刑警队长联手破案的双男主悬疑剧。', 'vod_content' => '檀健次金世佳二搭，双男主悬疑探案'],
    ['title' => '九重紫', 'description' => '2024古装重生剧', 'content' => '孟子义李昀锐主演，女主重生后与少年将军携手共谋，改变命运的故事。', 'vod_content' => '孟子义李昀锐主演，古装重生权谋剧'],
];

foreach ($tvShows as $index => $item) {
    $url = 'https://pan.quark.cn/s/tv' . str_pad($index + 1, 2, '0', STR_PAD_LEFT);
    $pic = 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/000000' . ($index + 10) . '.jpg';
    
    try {
        $stmt->execute([
            $item['title'], $url, $item['description'], $item['content'],
            0, 0, 0, null, 0, null, 3, $item['vod_content'], $pic,
            1, 0, $now, $now
        ]);
        echo "✓ 电视剧: {$item['title']}\n";
        $stats['tv']++;
    } catch (PDOException $e) {
        echo "✗ 电视剧导入失败: {$item['title']} - " . $e->getMessage() . "\n";
    }
}

// =====================================================
// 【4】最新热门动漫 (source_category_id = 4) - 5部
// =====================================================
$animes = [
    ['title' => '完美世界', 'description' => '玄幻修仙国漫', 'content' => '辰东小说改编，讲述石昊从大荒中崛起，最终成为荒天帝的传奇故事。', 'vod_content' => '辰东小说改编，石昊崛起成帝传奇'],
    ['title' => '斗破苍穹年番', 'description' => '玄幻修仙国漫', 'content' => '天蚕土豆小说改编，萧炎从废物少年成长为斗帝的励志故事持续更新中。', 'vod_content' => '天蚕土豆小说改编，萧炎斗帝之路'],
    ['title' => '仙逆', 'description' => '玄幻修仙国漫', 'content' => '耳根小说改编，讲述王林逆天改命，从凡人一步步走向仙途的传奇。', 'vod_content' => '耳根小说改编，王林逆天修仙传奇'],
    ['title' => '凡人修仙传', 'description' => '玄幻修仙国漫', 'content' => '忘语小说改编，韩立从凡人一步步修炼成仙，稳扎稳打的修仙之路。', 'vod_content' => '忘语小说改编，韩立稳健修仙之路'],
    ['title' => '吞噬星空', 'description' => '科幻修仙国漫', 'content' => '我吃西红柿小说改编，地球少年罗峰在宇宙中的崛起之路，科幻与修仙结合。', 'vod_content' => '我吃西红柿小说改编，宇宙科幻修仙'],
];

foreach ($animes as $index => $item) {
    $url = 'https://pan.quark.cn/s/anime' . str_pad($index + 1, 2, '0', STR_PAD_LEFT);
    $pic = 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/000000' . ($index + 15) . '.jpg';
    
    try {
        $stmt->execute([
            $item['title'], $url, $item['description'], $item['content'],
            0, 0, 0, null, 0, null, 4, $item['vod_content'], $pic,
            1, 0, $now, $now
        ]);
        echo "✓ 动漫: {$item['title']}\n";
        $stats['anime']++;
    } catch (PDOException $e) {
        echo "✗ 动漫导入失败: {$item['title']} - " . $e->getMessage() . "\n";
    }
}

// =====================================================
// 【5】最新热门综艺 (source_category_id = 5) - 5部
// =====================================================
$varietyShows = [
    ['title' => '奔跑吧·茶马古道篇', 'description' => '2024户外真人秀', 'content' => '奔跑吧特别季，沿着茶马古道展开冒险，嘉宾们体验传统文化与民俗风情。', 'vod_content' => '奔跑吧特别季，茶马古道文化之旅'],
    ['title' => '你好星期六', 'description' => '2024棚内综艺', 'content' => '快乐大本营 successor，何炅主持，每期邀请明星嘉宾进行游戏互动和才艺展示。', 'vod_content' => '何炅主持棚内综艺，明星游戏互动'],
    ['title' => '声生不息·大湾区季', 'description' => '2024音乐综艺', 'content' => '芒果TV音乐综艺，聚焦大湾区粤语金曲，两岸三地歌手同台献唱经典。', 'vod_content' => '大湾区粤语金曲，两岸三地歌手同台'],
    ['title' => '现在就出发2', 'description' => '2024旅行综艺', 'content' => '沈腾贾冰等明星自驾游，探索中国美景美食，轻松搞笑的旅行真人秀。', 'vod_content' => '沈腾贾冰自驾游，美食美景轻松搞笑'],
    ['title' => '五十公里桃花坞4', 'description' => '2024社交观察综艺', 'content' => '明星们在桃花坞共同生活，展现真实社交状态，探讨人际关系与生活态度。', 'vod_content' => '明星群居社交实验，真实人际关系观察'],
];

foreach ($varietyShows as $index => $item) {
    $url = 'https://pan.quark.cn/s/show' . str_pad($index + 1, 2, '0', STR_PAD_LEFT);
    $pic = 'https://p0.pipi.cn/mediapic/vod/00000000/00000000/00000000/00000000/000000' . ($index + 20) . '.jpg';
    
    try {
        $stmt->execute([
            $item['title'], $url, $item['description'], $item['content'],
            0, 0, 0, null, 0, null, 5, $item['vod_content'], $pic,
            1, 0, $now, $now
        ]);
        echo "✓ 综艺: {$item['title']}\n";
        $stats['variety']++;
    } catch (PDOException $e) {
        echo "✗ 综艺导入失败: {$item['title']} - " . $e->getMessage() . "\n";
    }
}

// 统计
echo "\n" . str_repeat("=", 50) . "\n";
echo "✅ 导入完成统计\n";
echo str_repeat("=", 50) . "\n";
echo "短剧: {$stats['short']} 部\n";
echo "电影: {$stats['movie']} 部\n";
echo "电视剧: {$stats['tv']} 部\n";
echo "动漫: {$stats['anime']} 部\n";
echo "综艺: {$stats['variety']} 部\n";
echo "总计: " . array_sum($stats) . " 部\n";
echo str_repeat("=", 50) . "\n";
echo "\n⚠️  注意: 网盘链接为占位符，请替换为真实资源链接\n";
echo "📁 项目地址: D:\phpstudy_pro\WWW\n";
echo "📍 前台网站: http://localhost/\n";
echo "🔧 后台管理: http://127.0.0.1/qfadmin/admin/login/\n";

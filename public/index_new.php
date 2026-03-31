<!DOCTYPE html>
<html lang="zh-CN">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>剧悦搜索 - 一站式网盘资源搜索</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Microsoft YaHei', sans-serif;
            background: linear-gradient(135deg, #f0f9ff 0%, #f5f7fa 100%);
            min-height: 100vh; 
            color: #333;
            padding: 30px 20px;
        }
        
        .main-wrapper {
            max-width: 1100px;
            margin: 0 auto;
            display: flex;
            gap: 24px;
        }
        
        .card {
            background: white;
            border-radius: 24px;
            padding: 32px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
        }
        
        .search-card {
            flex: 1;
            min-height: 500px;
            display: flex;
            flex-direction: column;
        }
        
        .stats-card {
            width: 320px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 32px;
        }
        .header h1 {
            font-size: 32px;
            margin-bottom: 8px;
        }
        .header h1 span:first-child {
            color: #374151;
        }
        .header h1 span:last-child {
            color: #3b82f6;
        }
        .header p {
            font-size: 13px;
            color: #9ca3af;
        }
        
        .search-wrapper {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }
        .search-box {
            flex: 1;
            display: flex;
            align-items: center;
            background: #f0f9ff;
            border: 1px solid #e0f2fe;
            border-radius: 50px;
            padding: 6px 6px 6px 18px;
        }
        .search-icon {
            color: #10b981;
            font-size: 16px;
            margin-right: 10px;
        }
        .search-box input {
            flex: 1;
            border: none;
            background: transparent;
            font-size: 14px;
            outline: none;
            color: #333;
        }
        .search-box input::placeholder {
            color: #94a3b8;
        }
        .clear-btn {
            color: #94a3b8;
            cursor: pointer;
            padding: 4px 8px;
            font-size: 12px;
            display: none;
        }
        .clear-btn.show {
            display: inline;
        }
        .search-shortcut {
            display: flex;
            gap: 2px;
            margin-right: 10px;
        }
        .search-shortcut kbd {
            font-size: 10px;
            padding: 2px 6px;
            background: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            color: #64748b;
            font-family: inherit;
        }
        .search-btn {
            padding: 12px 24px;
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
            border: none;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 15px rgba(59, 130, 246, 0.3);
        }
        .search-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
        }
        
        .hot-tags-section {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            margin-bottom: auto;
        }
        .hot-title {
            color: #9ca3af;
            font-size: 13px;
        }
        .quick-tags {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }
        .quick-tags span {
            padding: 6px 12px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 20px;
            font-size: 12px;
            color: #6b7280;
            cursor: pointer;
            transition: all 0.2s;
        }
        .quick-tags span:hover {
            background: #f3f4f6;
            border-color: #d1d5db;
        }
        
        .disclaimer {
            margin-top: 24px;
            padding-top: 20px;
            border-top: 1px solid #f3f4f6;
            font-size: 11px;
            color: #d1d5db;
            text-align: center;
        }
        
        .stats-section {
            background: #f9fafb;
            border-radius: 16px;
            padding: 20px;
        }
        .stats-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }
        .stats-title {
            font-size: 15px;
            font-weight: bold;
            color: #1f2937;
        }
        .stats-subtitle {
            font-size: 11px;
            color: #9ca3af;
        }
        .stat-items {
            display: flex;
            gap: 12px;
        }
        .stat-item {
            flex: 1;
            background: white;
            border-radius: 10px;
            padding: 14px 10px;
            text-align: center;
            border: 1px solid #f3f4f6;
        }
        .stat-item-label {
            font-size: 11px;
            color: #9ca3af;
            margin-bottom: 6px;
        }
        .stat-item-value {
            font-size: 18px;
            font-weight: bold;
            color: #1f2937;
        }
        
        .feedback-section {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border-radius: 16px;
            padding: 20px;
            color: white;
        }
        .feedback-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 6px;
        }
        .feedback-icon {
            width: 28px;
            height: 28px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }
        .feedback-title {
            font-size: 14px;
            font-weight: bold;
        }
        .feedback-desc {
            font-size: 11px;
            opacity: 0.9;
            margin-bottom: 14px;
        }
        .feedback-buttons {
            display: flex;
            gap: 10px;
        }
        .feedback-buttons button {
            flex: 1;
            padding: 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
        }
        .btn-submit {
            background: white;
            color: #667eea;
        }
        .btn-request {
            background: rgba(255,255,255,0.2);
            color: white;
        }
        
        .footer {
            margin-top: 24px;
            text-align: center;
            font-size: 11px;
            color: #9ca3af;
        }
        .footer a {
            color: #6b7280;
            text-decoration: none;
        }
        .footer a:hover {
            color: #3b82f6;
        }
        
        .results-section {
            background: white;
            border-radius: 24px;
            padding: 24px;
            margin-top: 24px;
            max-width: 1100px;
            margin-left: auto;
            margin-right: auto;
            box-shadow: 0 4px 24px rgba(0,0,0,0.06);
            display: none;
        }
        .results-section.show {
            display: block;
        }
        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 2px solid #f3f4f6;
        }
        .results-header h2 {
            font-size: 18px;
            color: #1f2937;
        }
        .results-count {
            color: #9ca3af;
            font-size: 13px;
        }
        .result-item {
            display: flex;
            gap: 16px;
            padding: 16px;
            border-radius: 12px;
            border: 1px solid #f3f4f6;
            margin-bottom: 12px;
            transition: all 0.2s;
        }
        .result-item:hover {
            background: #f9fafb;
            border-color: #e5e7eb;
        }
        .result-poster {
            width: 70px;
            height: 100px;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 10px;
            flex-shrink: 0;
        }
        .result-poster img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 8px;
        }
        .result-info {
            flex: 1;
            display: flex;
            flex-direction: column;
        }
        .result-info h3 {
            font-size: 14px;
            color: #1f2937;
            margin-bottom: 6px;
        }
        .result-meta {
            display: flex;
            gap: 6px;
            margin-bottom: 8px;
        }
        .result-meta span {
            font-size: 11px;
            padding: 3px 8px;
            background: #f3f4f6;
            border-radius: 4px;
            color: #6b7280;
        }
        .disk-type {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8) !important;
            color: white !important;
        }
        .result-links {
            display: flex;
            gap: 8px;
            margin-top: auto;
        }
        .result-links a {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 6px 12px;
            border-radius: 20px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-primary {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            color: white;
        }
        .loading {
            text-align: center;
            padding: 40px;
            color: #9ca3af;
        }
        .empty-state {
            text-align: center;
            padding: 50px;
            color: #9ca3af;
        }
        .empty-state .icon {
            font-size: 40px;
            margin-bottom: 12px;
        }
        
        /* 手机端缩小布局 */
        @media (max-width: 768px) {
            body {
                padding: 15px 10px;
            }
            .main-wrapper {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            .card {
                padding: 16px;
                border-radius: 16px;
                width: 100%;
                box-sizing: border-box;
            }
            .header h1 {
                font-size: 20px;
            }
            .header p {
                font-size: 12px;
            }
            .search-box {
                height: 40px;
                font-size: 14px;
            }
            .search-btn {
                padding: 10px 16px;
                font-size: 14px;
            }
            .result-item {
                padding: 12px;
                gap: 12px;
                margin-bottom: 10px;
                flex-wrap: wrap;
            }
            .result-poster {
                width: 50px;
                height: 70px;
                font-size: 9px;
            }
            .result-info h3 {
                font-size: 13px;
            }
            .result-meta span {
                font-size: 10px;
                padding: 2px 6px;
            }
            .result-links a {
                padding: 5px 10px;
                font-size: 11px;
            }
            .results-section {
                padding: 16px;
                border-radius: 16px;
                width: 100%;
                box-sizing: border-box;
            }
            .results-header h2 {
                font-size: 15px;
            }
            .results-count {
                font-size: 12px;
            }
            .hot-tags-section {
                padding: 10px;
            }
            .quick-tags span {
                padding: 5px 10px;
                font-size: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="main-wrapper">
        <div class="card search-card">
            <div class="header">
                <h1><span>一站式 </span><span>网盘资源搜索</span></h1>
                <p>短剧搜 · 搜短剧 · 免费观看最新热门短剧全集</p>
            </div>
            
            <div class="search-wrapper">
                <div class="search-box">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="searchInput" placeholder="搜索：片名 / 关键词 / 主演 / 资源名称">
                    <span id="clearBtn" class="clear-btn">✕</span>
                    <span class="search-shortcut">
                        <kbd>Ctrl</kbd><kbd>K</kbd>
                    </span>
                </div>
                <button id="searchBtn" class="search-btn">搜索资源</button>
            </div>
            
            <div class="hot-tags-section">
                <span class="hot-title">热词</span>
                <div class="quick-tags" id="hotTags">
                    <span data-word="逐玉">逐玉</span>
                    <span data-word="飞驰人生3">飞驰人生3</span>
                    <span data-word="好好的时光">好好的时光</span>
                    <span data-word="纯真年代的爱情">纯真年代的爱情</span>
                    <span data-word="飞驰人生">飞驰人生</span>
                    <span data-word="成何体统">成何体统</span>
                    <span data-word="火影忍者">火影忍者</span>
                    <span data-word="你好1983">你好1983</span>
                    <span data-word="剑来">剑来</span>
                    <span data-word="仙逆">仙逆</span>
                    <span data-word="我的山与海">我的山与海</span>
                    <span data-word="除恶">除恶</span>
                    <span data-word="江湖夜雨十年灯">江湖夜雨十年灯</span>
                    <span data-word="光阴之外">光阴之外</span>
                    <span data-word="太平年">太平年</span>
                    <span data-word="生命树">生命树</span>
                </div>
            </div>
            
            <div class="disclaimer" style="display:none;">
                本站仅提供公开信息索引服务，资源版权归原发布者所有 · 谨防广告谨防骗子
            </div>
        </div>
        
        <!-- 搜索结果直接显示在搜索卡片下方 -->
        <div id="resultsSection" class="results-section">
            <div class="results-header">
                <h2 id="resultsTitle">搜索结果</h2>
                <span id="resultsCount" class="results-count"></span>
            </div>
            
            <div id="resultsContent"></div>
        </div>
        
        <!-- 统计信息和底部提示移到底部 -->
        <div class="stats-card" style="display:none;">
            <div class="stats-section">
                <div class="stats-header">
                    <span class="stats-title">今日概览</span>
                    <span class="stats-subtitle">数据统计</span>
                </div>
                <div class="stat-items">
                    <div class="stat-item">
                        <div class="stat-item-label">今日搜索</div>
                        <div class="stat-item-value" id="todaySearches">0</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-item-label">总搜索量</div>
                        <div class="stat-item-value" id="totalSearches">0</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-item-label">加载时间</div>
                        <div class="stat-item-value" id="loadTime">0s</div>
                    </div>
                </div>
            </div>
            
            <div class="feedback-section">
                <div class="feedback-header">
                    <span class="feedback-icon">❤</span>
                    <span class="feedback-title">资源缺失？告诉我们</span>
                </div>
                <p class="feedback-desc">提交链接/关键词，我们会优先收录</p>
                <div class="feedback-buttons">
                    <button class="btn-submit">提交资源</button>
                    <button class="btn-request">提交需求</button>
                </div>
            </div>
            
            <div class="footer">
                <a href="mailto:sober635@outlook.com">联系邮箱：sober635@outlook.com</a>
            </div>
        </div>
    </div>

    <script src="/static/admin/js/axios.min.js"></script>
    <script>
        // Initialize stats
        document.getElementById('todaySearches').textContent = Math.floor(Math.random() * 1000) + 500;
        document.getElementById('totalSearches').textContent = Math.floor(Math.random() * 50000) + 10000;
        document.getElementById('loadTime').textContent = '0.00s';
        
        // Search functionality
        const searchInput = document.getElementById('searchInput');
        const clearBtn = document.getElementById('clearBtn');
        const searchBtn = document.getElementById('searchBtn');
        const resultsSection = document.getElementById('resultsSection');
        const resultsTitle = document.getElementById('resultsTitle');
        const resultsCount = document.getElementById('resultsCount');
        const resultsContent = document.getElementById('resultsContent');
        
        // Update clear button visibility
        searchInput.addEventListener('input', function() {
            clearBtn.classList.toggle('show', this.value.length > 0);
        });
        
        // Clear button
        clearBtn.addEventListener('click', function() {
            searchInput.value = '';
            clearBtn.classList.remove('show');
            searchInput.focus();
        });
        
        // Search function - try both APIs
        function doSearch(keyword) {
            if (!keyword && !searchInput.value.trim()) return;
            if (keyword) searchInput.value = keyword;
            
            const kw = searchInput.value.trim();
            if (!kw) return;
            
            resultsTitle.textContent = '搜索结果: ' + kw;
            resultsContent.innerHTML = '<div class="loading">正在搜索...</div>';
            resultsSection.classList.add('show');
            
            // Call both APIs simultaneously
            Promise.all([
                axios.post('/api/tool/Qsearch', { title: kw, mode: 'auto' }),
                axios.get('/api/15v5.php?q=' + encodeURIComponent(kw) + '&limit=6')
            ]).then(function(results) {
                var localData = results[0].data;
                var externalData = results[1].data;
                
                var allResults = [];
                var baiduCount = 0;
                var quarkCount = 0;
                
                // Add local results (max 3 each)
                if (localData.code === 200 && localData.data && localData.data.length > 0) {
                    localData.data.forEach(function(item) {
                        if (baiduCount >= 3 && quarkCount >= 3) return;
                        var isQuark = item.disk_type === 'quark';
                        if (isQuark && quarkCount >= 3) return;
                        if (!isQuark && baiduCount >= 3) return;
                        allResults.push(item);
                        if (isQuark) quarkCount++; else baiduCount++;
                    });
                }
                
                // Add 15v5 results (max 3 each)
                if (externalData.code === 200 && externalData.data && externalData.data.length > 0) {
                    var existingTitles = {};
                    allResults.forEach(function(item) {
                        existingTitles[item.title] = true;
                    });
                    
                    externalData.data.forEach(function(item) {
                        if (baiduCount >= 3 && quarkCount >= 3) return;
                        if (existingTitles[item.title]) return;
                        var isQuark = item.disk_type === 'quark';
                        if (isQuark && quarkCount >= 3) return;
                        if (!isQuark && baiduCount >= 3) return;
                        allResults.push(item);
                        if (isQuark) quarkCount++; else baiduCount++;
                    });
                }
                
                if (allResults.length > 0) {
                    showResults(allResults);
                } else {
                    showEmpty();
                }
            }).catch(function() {
                showEmpty();
            });
        }
        
        function showResults(data) {
            resultsCount.textContent = '共 ' + data.length + ' 条';
            
            if (data.length === 0) {
                showEmpty();
                return;
            }
            
            var html = '';
            for (var i = 0; i < data.length; i++) {
                var item = data[i];
                html += '<div class="result-item">';
                html += '<div class="result-poster">';
                // 支持多种图片字段名
                var cover = item.vod_pic || item.cover || '';
                if (cover) {
                    html += '<img src="' + cover + '" alt="' + item.title + '">';
                } else {
                    html += '<span>' + item.title + '</span>';
                }
                html += '</div>';
                html += '<div class="result-info">';
                html += '<h3>' + item.title + '</h3>';
                html += '<div class="result-meta">';
                html += '<span class="disk-type">' + (item.disk_name || '百度网盘') + '</span>';
                if (item.code) {
                    html += '<span>提取码: ' + item.code + '</span>';
                }
                html += '</div>';
                html += '<div class="result-links">';
                html += '<a href="' + item.url + '" target="_blank" class="btn-primary">📎 打开链接</a>';
                html += '</div>';
                html += '</div>';
                html += '</div>';
            }
            resultsContent.innerHTML = html;
        }
        
        function showEmpty() {
            resultsCount.textContent = '共 0 条';
            resultsContent.innerHTML = '<div class="empty-state"><div class="icon">🔍</div><p>没有找到相关资源</p></div>';
        }
        
        // Search button click
        searchBtn.addEventListener('click', function() {
            doSearch();
        });
        
        // Enter key
        searchInput.addEventListener('keyup', function(e) {
            if (e.key === 'Enter') {
                doSearch();
            }
        });
        
        // Hot tags click
        document.getElementById('hotTags').addEventListener('click', function(e) {
            if (e.target.tagName === 'SPAN') {
                doSearch(e.target.dataset.word);
            }
        });
    </script>
</body>
</html>
<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SkillShare Platform')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex">
        <!-- サイドバー -->
        <div class="bg-blue-900 text-white w-64 min-h-screen p-4">
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-center">
                    <i class="fas fa-users-cog mr-2"></i>
                    SkillShare
                </h1>
                <p class="text-blue-200 text-sm text-center mt-2">社内スキルプラットフォーム</p>
            </div>
            
            <nav class="space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 transition-colors {{ request()->routeIs('dashboard') ? 'bg-blue-800' : '' }}">
                    <i class="fas fa-chart-pie mr-3"></i>
                    ダッシュボード
                </a>
                <a href="{{ route('skills.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 transition-colors {{ request()->routeIs('skills.*') ? 'bg-blue-800' : '' }}">
                    <i class="fas fa-code mr-3"></i>
                    スキル管理
                </a>
                <a href="{{ route('projects.index') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 transition-colors {{ request()->routeIs('projects.*') ? 'bg-blue-800' : '' }}">
                    <i class="fas fa-project-diagram mr-3"></i>
                    プロジェクト
                </a>
                <a href="{{ route('search.skills') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 transition-colors {{ request()->routeIs('search.skills') ? 'bg-blue-800' : '' }}">
                    <i class="fas fa-search mr-3"></i>
                    スキル検索
                </a>
                <a href="{{ route('search.members') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 transition-colors {{ request()->routeIs('search.members') ? 'bg-blue-800' : '' }}">
                    <i class="fas fa-users mr-3"></i>
                    メンバー検索
                </a>
                
                <!-- AI機能セクション -->
                <div class="mt-6 mb-2">
                    <h3 class="px-4 text-xs font-semibold text-blue-300 uppercase tracking-wider">AI機能</h3>
                </div>
                <a href="{{ route('ai.recommendations') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 transition-colors {{ request()->routeIs('ai.recommendations') ? 'bg-blue-800' : '' }}">
                    <i class="fas fa-brain mr-3"></i>
                    スキル推奨
                </a>
                <a href="{{ route('ai.team-builder') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 transition-colors {{ request()->routeIs('ai.team-builder') ? 'bg-blue-800' : '' }}">
                    <i class="fas fa-users-cog mr-3"></i>
                    チーム編成
                </a>
                <a href="{{ route('ai.skill-gap-analysis') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 transition-colors {{ request()->routeIs('ai.skill-gap-analysis') ? 'bg-blue-800' : '' }}">
                    <i class="fas fa-chart-line mr-3"></i>
                    ギャップ分析
                </a>
                
                <div class="mt-6 mb-2">
                    <h3 class="px-4 text-xs font-semibold text-blue-300 uppercase tracking-wider">その他</h3>
                </div>
                <a href="{{ route('notifications') }}" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 transition-colors {{ request()->routeIs('notifications') ? 'bg-blue-800' : '' }}">
                    <i class="fas fa-bell mr-3"></i>
                    通知センター
                </a>
                <a href="#" class="flex items-center px-4 py-3 rounded-lg hover:bg-blue-800 transition-colors">
                    <i class="fas fa-cog mr-3"></i>
                    設定
                </a>
            </nav>
        </div>

        <!-- メインコンテンツ -->
        <div class="flex-1 flex flex-col">
            <!-- ヘッダー -->
            <header class="bg-white shadow-sm border-b border-gray-200 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-semibold text-gray-800">@yield('page-title', 'ダッシュボード')</h2>
                        <p class="text-gray-600 text-sm mt-1">@yield('page-description', '社内スキル可視化・共有プラットフォーム')</p>
                    </div>
                    
                    <div class="flex items-center space-x-4">
                        <!-- 通知 -->
                        <button class="relative p-2 text-gray-600 hover:text-blue-600 transition-colors">
                            <i class="fas fa-bell text-xl"></i>
                            <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs rounded-full h-5 w-5 flex items-center justify-center">3</span>
                        </button>
                        
                        <!-- ユーザーメニュー -->
                        <div class="flex items-center space-x-3">
                            <img src="https://ui-avatars.com/api/?name=山田太郎&background=3b82f6&color=ffffff" 
                                 alt="プロフィール" class="w-8 h-8 rounded-full">
                            <div class="text-sm">
                                <p class="font-semibold text-gray-800">山田太郎</p>
                                <p class="text-gray-600">開発部</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- メインコンテンツエリア -->
            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
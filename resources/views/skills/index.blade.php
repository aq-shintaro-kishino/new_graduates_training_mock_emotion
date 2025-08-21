@extends('layout')

@section('title', 'スキル管理 | SkillShare Platform')
@section('page-title', 'スキル管理')
@section('page-description', '社内で活用されているスキルの一覧と管理')

@section('content')
<div class="space-y-6">
    <!-- ヘッダーアクション -->
    <div class="flex items-center justify-between">
        <div class="flex items-center space-x-4">
            <!-- 検索 -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i class="fas fa-search text-gray-400"></i>
                </div>
                <input type="text" 
                       placeholder="スキルを検索..." 
                       class="pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent w-64">
            </div>
            
            <!-- カテゴリフィルター -->
            <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                <option value="">すべてのカテゴリ</option>
                <option value="フロントエンド">フロントエンド</option>
                <option value="バックエンド">バックエンド</option>
                <option value="インフラ">インフラ</option>
                <option value="データベース">データベース</option>
                <option value="デザイン">デザイン</option>
            </select>
        </div>
        
        <div class="flex items-center space-x-3">
            <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-plus mr-2"></i>
                新しいスキルを追加
            </button>
            
            <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg transition-colors">
                <i class="fas fa-download mr-2"></i>
                エクスポート
            </button>
        </div>
    </div>

    <!-- 統計カード -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">総スキル数</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $skills->count() }}</p>
                </div>
                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-code text-blue-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">最も人気</p>
                    <p class="text-lg font-bold text-gray-900">{{ $skills->sortByDesc('users_count')->first()['name'] ?? 'N/A' }}</p>
                </div>
                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-star text-green-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">カテゴリ数</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $skills->pluck('category')->unique()->count() }}</p>
                </div>
                <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-layer-group text-purple-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm p-4 border-l-4 border-orange-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-600">平均スキル保有者</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($skills->avg('users_count'), 0) }}人</p>
                </div>
                <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-users text-orange-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- スキルグリッド -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">スキル一覧</h3>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 p-6">
            @foreach($skills as $skill)
            <div class="bg-gray-50 rounded-lg p-6 hover:shadow-md transition-shadow border-l-4 border-blue-500">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex-1">
                        <h4 class="text-lg font-semibold text-gray-900 mb-1">{{ $skill['name'] }}</h4>
                        <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full 
                            @php
                                $categoryColors = [
                                    'フロントエンド' => 'bg-blue-100 text-blue-800',
                                    'バックエンド' => 'bg-green-100 text-green-800',
                                    'インフラ' => 'bg-purple-100 text-purple-800',
                                    'データベース' => 'bg-yellow-100 text-yellow-800',
                                    'デザイン' => 'bg-pink-100 text-pink-800'
                                ];
                                echo $categoryColors[$skill['category']] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                        ">
                            {{ $skill['category'] }}
                        </span>
                    </div>
                </div>
                
                <p class="text-sm text-gray-600 mb-4">{{ $skill['description'] }}</p>
                
                <div class="flex items-center justify-between">
                    <div class="flex items-center text-sm text-gray-500">
                        <i class="fas fa-users mr-1"></i>
                        <span class="font-medium">{{ $skill['users_count'] }}人が保有</span>
                    </div>
                    
                    <div class="flex items-center space-x-2">
                        <button class="p-2 text-gray-400 hover:text-blue-600 transition-colors" title="詳細を見る">
                            <i class="fas fa-eye"></i>
                        </button>
                        <button class="p-2 text-gray-400 hover:text-green-600 transition-colors" title="編集">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="p-2 text-gray-400 hover:text-red-600 transition-colors" title="削除">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                
                <!-- スキルレベル分布 -->
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <div class="flex items-center justify-between text-xs text-gray-500 mb-2">
                        <span>スキルレベル分布</span>
                    </div>
                    <div class="grid grid-cols-4 gap-1">
                        @php
                            $levels = ['初級', '中級', '上級', 'エキスパート'];
                            $levelColors = ['bg-green-200', 'bg-yellow-200', 'bg-orange-200', 'bg-red-200'];
                            $distribution = [30, 40, 25, 5]; // サンプルデータ
                        @endphp
                        @foreach($levels as $index => $level)
                        <div class="text-center">
                            <div class="h-2 {{ $levelColors[$index] }} rounded mb-1"></div>
                            <div class="text-xs text-gray-600">{{ $distribution[$index] }}%</div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- ページネーション -->
    <div class="flex items-center justify-between bg-white px-6 py-3 rounded-lg shadow-sm">
        <div class="flex items-center text-sm text-gray-700">
            <span>表示中: <span class="font-medium">1</span> - <span class="font-medium">{{ $skills->count() }}</span> 件 / 全 <span class="font-medium">{{ $skills->count() }}</span> 件</span>
        </div>
        <div class="flex items-center space-x-2">
            <button class="px-3 py-1 text-sm bg-gray-100 text-gray-600 rounded hover:bg-gray-200 transition-colors" disabled>
                <i class="fas fa-chevron-left mr-1"></i>前
            </button>
            <button class="px-3 py-1 text-sm bg-blue-600 text-white rounded">1</button>
            <button class="px-3 py-1 text-sm bg-gray-100 text-gray-600 rounded hover:bg-gray-200 transition-colors" disabled>
                次<i class="fas fa-chevron-right ml-1"></i>
            </button>
        </div>
    </div>
</div>

<!-- スキル詳細モーダル（実装時に使用） -->
<div id="skillModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50" style="display: none;">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center">
        <div class="bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <!-- モーダルコンテンツはJavaScriptで動的に設定 -->
        </div>
    </div>
</div>
@endsection
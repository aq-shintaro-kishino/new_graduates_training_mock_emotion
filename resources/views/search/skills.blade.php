@extends('layout')

@section('title', '高度なスキル検索 | SkillShare Platform')
@section('page-title', '高度なスキル検索')
@section('page-description', '条件を指定してスキルを検索・フィルタリング')

@section('content')
<div class="space-y-6" x-data="skillSearch()">
    <!-- 検索フィルター -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="GET" action="{{ route('search.skills') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- テキスト検索 -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">キーワード検索</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400"></i>
                        </div>
                        <input type="text" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="スキル名や説明で検索..."
                               class="pl-10 w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>

                <!-- カテゴリフィルター -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">カテゴリ</label>
                    <select name="category" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">すべてのカテゴリ</option>
                        @foreach($categories as $category)
                        <option value="{{ $category }}" {{ request('category') === $category ? 'selected' : '' }}>
                            {{ $category }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- レベルフィルター -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">スキルレベル</label>
                    <select name="level" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">すべてのレベル</option>
                        @foreach($levels as $value => $label)
                        <option value="{{ $value }}" {{ request('level') === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- ソート -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">並び順</label>
                    <select name="sort" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="name" {{ request('sort') === 'name' ? 'selected' : '' }}>名前順</option>
                        <option value="users_count" {{ request('sort') === 'users_count' ? 'selected' : '' }}>人気順</option>
                        <option value="projects_count" {{ request('sort') === 'projects_count' ? 'selected' : '' }}>プロジェクト使用数</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                        <i class="fas fa-search mr-2"></i>
                        検索実行
                    </button>
                    <a href="{{ route('search.skills') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-colors">
                        <i class="fas fa-times mr-2"></i>
                        リセット
                    </a>
                </div>
                
                <div class="flex items-center space-x-3">
                    <div class="text-sm text-gray-600">
                        {{ $skills->count() }}件の結果
                    </div>
                    <div class="flex items-center space-x-2">
                        <button @click="viewMode = 'grid'" 
                                :class="viewMode === 'grid' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-600'"
                                class="p-2 rounded-lg transition-colors">
                            <i class="fas fa-th"></i>
                        </button>
                        <button @click="viewMode = 'list'" 
                                :class="viewMode === 'list' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-600'"
                                class="p-2 rounded-lg transition-colors">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- 結果表示 -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <!-- グリッドビュー -->
        <div x-show="viewMode === 'grid'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 p-6">
            @foreach($skills as $skill)
            <div class="bg-gradient-to-br from-white to-gray-50 rounded-lg p-6 border border-gray-200 hover:shadow-lg transition-all duration-300 hover:scale-105">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <h3 class="text-xl font-bold text-gray-900 mb-2">{{ $skill['name'] }}</h3>
                        <span class="inline-flex px-3 py-1 text-sm font-medium rounded-full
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
                    <div class="text-right">
                        @php
                            $levelColors = [
                                'beginner' => 'bg-green-100 text-green-800',
                                'intermediate' => 'bg-yellow-100 text-yellow-800',
                                'advanced' => 'bg-orange-100 text-orange-800',
                                'expert' => 'bg-red-100 text-red-800'
                            ];
                            $levelLabels = [
                                'beginner' => '初級',
                                'intermediate' => '中級',
                                'advanced' => '上級',
                                'expert' => 'エキスパート'
                            ];
                        @endphp
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $levelColors[$skill['level']] }}">
                            {{ $levelLabels[$skill['level']] }}
                        </span>
                    </div>
                </div>
                
                <p class="text-gray-600 mb-4 text-sm leading-relaxed">{{ $skill['description'] }}</p>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center text-gray-500">
                            <i class="fas fa-users mr-2"></i>
                            保有者数
                        </span>
                        <span class="font-semibold text-blue-600">{{ $skill['users_count'] }}人</span>
                    </div>
                    
                    <div class="flex items-center justify-between text-sm">
                        <span class="flex items-center text-gray-500">
                            <i class="fas fa-project-diagram mr-2"></i>
                            使用プロジェクト
                        </span>
                        <span class="font-semibold text-green-600">{{ $skill['projects_count'] }}件</span>
                    </div>
                    
                    <!-- 進捗バー -->
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min(100, ($skill['users_count'] / 50) * 100) }}%"></div>
                    </div>
                </div>
                
                <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-200">
                    <button class="text-blue-600 hover:text-blue-800 font-medium text-sm transition-colors">
                        <i class="fas fa-eye mr-1"></i>
                        詳細を見る
                    </button>
                    <button class="text-green-600 hover:text-green-800 font-medium text-sm transition-colors">
                        <i class="fas fa-plus mr-1"></i>
                        スキルに追加
                    </button>
                </div>
            </div>
            @endforeach
        </div>

        <!-- リストビュー -->
        <div x-show="viewMode === 'list'" class="overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">スキル</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">カテゴリ</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">レベル</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">保有者数</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">プロジェクト</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">アクション</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($skills as $skill)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $skill['name'] }}</div>
                                <div class="text-sm text-gray-500">{{ $skill['description'] }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full
                                @php
                                    echo $categoryColors[$skill['category']] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                            ">
                                {{ $skill['category'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $levelColors[$skill['level']] }}">
                                {{ $levelLabels[$skill['level']] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <div class="flex items-center">
                                <span class="mr-2">{{ $skill['users_count'] }}人</span>
                                <div class="w-16 bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: {{ min(100, ($skill['users_count'] / 50) * 100) }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $skill['projects_count'] }}件</td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <button class="text-blue-600 hover:text-blue-900 transition-colors">詳細</button>
                            <button class="text-green-600 hover:text-green-900 transition-colors">追加</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function skillSearch() {
    return {
        viewMode: 'grid',
        init() {
            // 初期化処理
        }
    }
}
</script>
@endsection
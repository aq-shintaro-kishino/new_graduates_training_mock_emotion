@extends('layout')

@section('title', 'メンバー検索 | SkillShare Platform')
@section('page-title', 'メンバー検索')
@section('page-description', 'スキルや部署でメンバーを検索・フィルタリング')

@section('content')
<div class="space-y-6" x-data="memberSearch()">
    <!-- 検索フィルター -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <form method="GET" action="{{ route('search.members') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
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
                               placeholder="名前や役職で検索..."
                               class="pl-10 w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                </div>

                <!-- 部署フィルター -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">部署</label>
                    <select name="department" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">すべての部署</option>
                        @foreach($departments as $department)
                        <option value="{{ $department }}" {{ request('department') === $department ? 'selected' : '' }}>
                            {{ $department }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- スキルフィルター -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">保有スキル</label>
                    <select name="skill" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">すべてのスキル</option>
                        @foreach($availableSkills as $skill)
                        <option value="{{ $skill }}" {{ request('skill') === $skill ? 'selected' : '' }}>
                            {{ $skill }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <!-- メンター -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">メンター</label>
                    <select name="mentor" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">すべて</option>
                        <option value="1" {{ request('mentor') === '1' ? 'selected' : '' }}>メンター可能</option>
                    </select>
                </div>

                <!-- 検索ボタン -->
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-search mr-2"></i>
                        検索
                    </button>
                </div>
            </div>

            <div class="flex items-center justify-between">
                <a href="{{ route('search.members') }}" class="text-gray-500 hover:text-gray-700 text-sm transition-colors">
                    <i class="fas fa-times mr-1"></i>
                    フィルターをリセット
                </a>
                
                <div class="flex items-center space-x-3">
                    <div class="text-sm text-gray-600">
                        {{ $members->count() }}人のメンバー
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
            @foreach($members as $member)
            <div class="bg-gradient-to-br from-white to-blue-50 rounded-lg p-6 border border-gray-200 hover:shadow-lg transition-all duration-300 hover:scale-105">
                <div class="flex items-center space-x-4 mb-4">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($member['name']) }}&background=3b82f6&color=ffffff&size=60" 
                         alt="{{ $member['name'] }}" 
                         class="w-15 h-15 rounded-full border-2 border-blue-200">
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-gray-900">{{ $member['name'] }}</h3>
                        <p class="text-sm text-gray-600">{{ $member['position'] }}</p>
                        <div class="flex items-center mt-1">
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full 
                                @php
                                    $deptColors = [
                                        '開発部' => 'bg-blue-100 text-blue-800',
                                        'デザイン部' => 'bg-pink-100 text-pink-800',
                                        'データ部' => 'bg-green-100 text-green-800',
                                        'インフラ部' => 'bg-purple-100 text-purple-800',
                                        'セキュリティ部' => 'bg-red-100 text-red-800'
                                    ];
                                    echo $deptColors[$member['department']] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                            ">
                                {{ $member['department'] }}
                            </span>
                            @if($member['mentor'])
                            <span class="ml-2 inline-flex px-2 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">
                                <i class="fas fa-graduation-cap mr-1"></i>
                                メンター
                            </span>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500">経験年数</span>
                        <span class="font-semibold text-blue-600">{{ $member['experience'] }}年</span>
                    </div>
                    
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-500">プロジェクト参加</span>
                        <span class="font-semibold text-green-600">{{ $member['projects'] }}件</span>
                    </div>
                    
                    <div>
                        <span class="text-sm text-gray-500 block mb-2">保有スキル</span>
                        <div class="flex flex-wrap gap-1">
                            @foreach($member['skills'] as $skill)
                            <span class="inline-flex px-2 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded">
                                {{ $skill }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                </div>
                
                <div class="flex items-center justify-between mt-4 pt-4 border-t border-gray-200">
                    <button class="text-blue-600 hover:text-blue-800 font-medium text-sm transition-colors">
                        <i class="fas fa-user mr-1"></i>
                        プロフィール
                    </button>
                    <button class="text-green-600 hover:text-green-800 font-medium text-sm transition-colors">
                        <i class="fas fa-comments mr-1"></i>
                        コンタクト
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">メンバー</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">部署・役職</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">経験</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">保有スキル</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">メンター</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">アクション</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($members as $member)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($member['name']) }}&background=3b82f6&color=ffffff&size=40" 
                                     alt="{{ $member['name'] }}" 
                                     class="w-10 h-10 rounded-full mr-3">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $member['name'] }}</div>
                                    <div class="text-sm text-gray-500">{{ $member['projects'] }}プロジェクト参加</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm text-gray-900">{{ $member['position'] }}</div>
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full 
                                @php
                                    echo $deptColors[$member['department']] ?? 'bg-gray-100 text-gray-800';
                                @endphp
                            ">
                                {{ $member['department'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $member['experience'] }}年</td>
                        <td class="px-6 py-4">
                            <div class="flex flex-wrap gap-1">
                                @foreach($member['skills'] as $index => $skill)
                                    @if($index < 3)
                                    <span class="inline-flex px-2 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded">
                                        {{ $skill }}
                                    </span>
                                    @elseif($index === 3)
                                    <span class="inline-flex px-2 py-1 text-xs font-medium bg-gray-200 text-gray-600 rounded">
                                        +{{ count($member['skills']) - 3 }}
                                    </span>
                                    @break
                                    @endif
                                @endforeach
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($member['mentor'])
                            <span class="inline-flex px-2 py-1 text-xs font-semibold bg-yellow-100 text-yellow-800 rounded-full">
                                <i class="fas fa-graduation-cap mr-1"></i>
                                可能
                            </span>
                            @else
                            <span class="text-gray-400 text-sm">-</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <button class="text-blue-600 hover:text-blue-900 transition-colors">プロフィール</button>
                            <button class="text-green-600 hover:text-green-900 transition-colors">コンタクト</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- メンバー統計 -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-white rounded-lg shadow-sm p-4">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-users text-blue-600"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">総メンバー</p>
                    <p class="text-lg font-bold text-gray-900">{{ $members->count() }}人</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm p-4">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-yellow-100 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-graduation-cap text-yellow-600"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">メンター</p>
                    <p class="text-lg font-bold text-gray-900">{{ $members->where('mentor', true)->count() }}人</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm p-4">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-chart-line text-green-600"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">平均経験年数</p>
                    <p class="text-lg font-bold text-gray-900">{{ number_format($members->avg('experience'), 1) }}年</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm p-4">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-project-diagram text-purple-600"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">平均参加PJ</p>
                    <p class="text-lg font-bold text-gray-900">{{ number_format($members->avg('projects'), 1) }}件</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function memberSearch() {
    return {
        viewMode: 'grid',
        init() {
            // 初期化処理
        }
    }
}
</script>
@endsection
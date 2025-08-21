@extends('layout')

@section('title', $user['name'] . 'のプロフィール | SkillShare Platform')
@section('page-title', $user['name'] . 'のプロフィール')
@section('page-description', 'スキル・経験・プロジェクト履歴を確認')

@section('content')
<div class="space-y-6" x-data="profilePage()">
    <!-- プロフィールヘッダー -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg overflow-hidden">
        <div class="px-6 py-8 text-white">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-6">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user['name']) }}&background=ffffff&color=3b82f6&size=120" 
                         alt="{{ $user['name'] }}" 
                         class="w-24 h-24 rounded-full border-4 border-white shadow-lg">
                    <div>
                        <h1 class="text-3xl font-bold">{{ $user['name'] }}</h1>
                        <p class="text-xl text-blue-100 mt-1">{{ $user['position'] }}</p>
                        <div class="flex items-center space-x-4 mt-2">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-white bg-opacity-20">
                                <i class="fas fa-building mr-2"></i>
                                {{ $user['department'] }}
                            </span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-white bg-opacity-20">
                                <i class="fas fa-calendar mr-2"></i>
                                入社 {{ \Carbon\Carbon::parse($user['hire_date'])->format('Y年m月') }}
                            </span>
                        </div>
                    </div>
                </div>
                
                <div class="text-right">
                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center px-4 py-2 bg-white text-blue-600 rounded-lg hover:bg-gray-100 transition-colors">
                        <i class="fas fa-edit mr-2"></i>
                        プロフィール編集
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 統計カード -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-briefcase text-blue-600 text-lg"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">経験年数</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $user['experience_years'] }}年</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-code text-green-600 text-lg"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">保有スキル</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $skills->count() }}個</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-purple-500">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-project-diagram text-purple-600 text-lg"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">参加プロジェクト</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $user['projects_count'] }}件</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-yellow-500">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-graduation-cap text-yellow-600 text-lg"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">メンターセッション</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $user['mentor_sessions'] }}回</p>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- 左カラム -->
        <div class="lg:col-span-2 space-y-6">
            <!-- 自己紹介 -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-user mr-2 text-blue-600"></i>
                    自己紹介
                </h3>
                <p class="text-gray-700 leading-relaxed">{{ $user['bio'] }}</p>
            </div>

            <!-- スキル一覧 -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between mb-6">
                    <h3 class="text-lg font-semibold text-gray-800">
                        <i class="fas fa-code mr-2 text-green-600"></i>
                        保有スキル
                    </h3>
                    <div class="flex items-center space-x-2">
                        <button @click="skillView = 'grid'" 
                                :class="skillView === 'grid' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-600'"
                                class="p-2 rounded transition-colors">
                            <i class="fas fa-th"></i>
                        </button>
                        <button @click="skillView = 'list'" 
                                :class="skillView === 'list' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-600'"
                                class="p-2 rounded transition-colors">
                            <i class="fas fa-list"></i>
                        </button>
                    </div>
                </div>

                <!-- スキルグリッドビュー -->
                <div x-show="skillView === 'grid'" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($skills as $skill)
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition-shadow">
                        <div class="flex items-start justify-between mb-2">
                            <h4 class="font-semibold text-gray-900">{{ $skill['name'] }}</h4>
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
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $levelColors[$skill['proficiency_level']] }}">
                                {{ $levelLabels[$skill['proficiency_level']] }}
                            </span>
                        </div>
                        
                        <div class="text-sm text-gray-600 space-y-1">
                            <p>カテゴリ: {{ $skill['category'] }}</p>
                            <p>経験: {{ $skill['years_of_experience'] }}年</p>
                            <div class="flex items-center space-x-3 mt-2">
                                @if($skill['willing_to_mentor'])
                                <span class="inline-flex items-center text-xs text-green-600">
                                    <i class="fas fa-graduation-cap mr-1"></i>
                                    メンター可能
                                </span>
                                @endif
                                @if($skill['seeking_mentorship'])
                                <span class="inline-flex items-center text-xs text-blue-600">
                                    <i class="fas fa-user-graduate mr-1"></i>
                                    メンター希望
                                </span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- スキルリストビュー -->
                <div x-show="skillView === 'list'" class="overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">スキル</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">レベル</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">経験</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">メンター</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($skills as $skill)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $skill['name'] }}</div>
                                        <div class="text-sm text-gray-500">{{ $skill['category'] }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $levelColors[$skill['proficiency_level']] }}">
                                        {{ $levelLabels[$skill['proficiency_level']] }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $skill['years_of_experience'] }}年</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    @if($skill['willing_to_mentor'])
                                    <span class="text-green-600">可能</span>
                                    @elseif($skill['seeking_mentorship'])
                                    <span class="text-blue-600">希望</span>
                                    @else
                                    <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- プロジェクト履歴 -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-project-diagram mr-2 text-purple-600"></i>
                    プロジェクト履歴
                </h3>
                <div class="space-y-4">
                    @foreach($projects as $project)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex items-start justify-between">
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900">{{ $project['name'] }}</h4>
                                <p class="text-sm text-gray-600 mt-1">{{ $project['role'] }}</p>
                                <p class="text-sm text-gray-500 mt-1">
                                    開始日: {{ \Carbon\Carbon::parse($project['start_date'])->format('Y年m月d日') }}
                                </p>
                                <div class="flex flex-wrap gap-1 mt-2">
                                    @foreach($project['skills_used'] as $skill)
                                    <span class="inline-flex px-2 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded">
                                        {{ $skill }}
                                    </span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="ml-4">
                                @php
                                    $statusColors = [
                                        'active' => 'bg-green-100 text-green-800',
                                        'planning' => 'bg-yellow-100 text-yellow-800',
                                        'completed' => 'bg-blue-100 text-blue-800',
                                        'on_hold' => 'bg-red-100 text-red-800'
                                    ];
                                    $statusLabels = [
                                        'active' => '進行中',
                                        'planning' => '計画中',
                                        'completed' => '完了',
                                        'on_hold' => '保留中'
                                    ];
                                @endphp
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $statusColors[$project['status']] }}">
                                    {{ $statusLabels[$project['status']] }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- 右カラム -->
        <div class="space-y-6">
            <!-- 連絡先情報 -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-address-card mr-2 text-indigo-600"></i>
                    連絡先情報
                </h3>
                <div class="space-y-3">
                    <div class="flex items-center">
                        <i class="fas fa-envelope text-gray-400 w-5"></i>
                        <span class="ml-3 text-sm text-gray-900">{{ $user['email'] }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-building text-gray-400 w-5"></i>
                        <span class="ml-3 text-sm text-gray-900">{{ $user['department'] }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-id-badge text-gray-400 w-5"></i>
                        <span class="ml-3 text-sm text-gray-900">{{ $user['position'] }}</span>
                    </div>
                </div>
                
                <div class="mt-4 pt-4 border-t border-gray-200">
                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                        <i class="fas fa-comments mr-2"></i>
                        メッセージを送る
                    </button>
                </div>
            </div>

            <!-- メンター関係 -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-users mr-2 text-yellow-600"></i>
                    メンター関係
                </h3>
                <div class="space-y-3">
                    @foreach($mentorRelations as $relation)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                        <div class="flex items-center">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($relation['name']) }}&background=3b82f6&color=ffffff&size=32" 
                                 alt="{{ $relation['name'] }}" 
                                 class="w-8 h-8 rounded-full mr-3">
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $relation['name'] }}</p>
                                <p class="text-xs text-gray-500">{{ $relation['skill'] }}</p>
                            </div>
                        </div>
                        <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full 
                            {{ $relation['type'] === 'mentor' ? 'bg-green-100 text-green-800' : 'bg-blue-100 text-blue-800' }}">
                            {{ $relation['type'] === 'mentor' ? 'メンター' : 'メンティー' }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- スキル成長グラフ -->
            <div class="bg-white rounded-lg shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-chart-line mr-2 text-green-600"></i>
                    スキル成長トレンド
                </h3>
                <div class="h-48 flex items-center justify-center bg-gray-50 rounded-lg">
                    <div class="text-center">
                        <i class="fas fa-chart-line text-4xl text-gray-300 mb-2"></i>
                        <p class="text-sm text-gray-500">成長データを表示予定</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function profilePage() {
    return {
        skillView: 'grid',
        init() {
            // 初期化処理
        }
    }
}
</script>
@endsection
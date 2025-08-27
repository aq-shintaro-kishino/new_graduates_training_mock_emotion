@extends('layout')

@section('title', 'プロジェクト管理 | SkillShare Platform')
@section('page-title', 'プロジェクト管理')
@section('page-description', '全社プロジェクトの進捗とスキル要件を一元管理')

@section('content')
<div class="space-y-6" x-data="projectManagement()">
    <!-- プロジェクト統計 -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        @php
            $totalProjects = $projects->count();
            $activeProjects = $projects->where('status', 'active')->count();
            $completedProjects = $projects->where('status', 'completed')->count();
            $totalBudget = $projects->sum('budget');
        @endphp
        
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-project-diagram text-blue-600 text-lg"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">総プロジェクト数</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalProjects }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-play text-green-600 text-lg"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">進行中</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $activeProjects }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-purple-500">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-check text-purple-600 text-lg"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">完了済み</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $completedProjects }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-orange-500">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-yen-sign text-orange-600 text-lg"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">総予算</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($totalBudget / 1000000, 0) }}M円</p>
                </div>
            </div>
        </div>
    </div>

    <!-- フィルターとアクション -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <div class="flex items-center space-x-4">
                <!-- ステータスフィルター -->
                <select x-model="statusFilter" class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">すべてのステータス</option>
                    <option value="planning">計画中</option>
                    <option value="active">進行中</option>
                    <option value="completed">完了</option>
                    <option value="on_hold">保留中</option>
                </select>
                
                <!-- 優先度フィルター -->
                <select x-model="priorityFilter" class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">すべての優先度</option>
                    <option value="critical">緊急</option>
                    <option value="high">高</option>
                    <option value="medium">中</option>
                    <option value="low">低</option>
                </select>
                
                <!-- 部署フィルター -->
                <select x-model="departmentFilter" class="border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    <option value="">すべての部署</option>
                    <option value="開発部">開発部</option>
                    <option value="デザイン部">デザイン部</option>
                    <option value="データ部">データ部</option>
                    <option value="インフラ部">インフラ部</option>
                    <option value="セキュリティ部">セキュリティ部</option>
                </select>
            </div>
            
            <div class="flex items-center space-x-3">
                <div class="flex items-center space-x-2">
                    <button @click="viewMode = 'grid'" 
                            :class="viewMode === 'grid' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-600'"
                            class="p-2 rounded transition-colors">
                        <i class="fas fa-th"></i>
                    </button>
                    <button @click="viewMode = 'list'" 
                            :class="viewMode === 'list' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-600'"
                            class="p-2 rounded transition-colors">
                        <i class="fas fa-list"></i>
                    </button>
                </div>
                
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                    <i class="fas fa-plus mr-2"></i>
                    新規プロジェクト
                </button>
            </div>
        </div>
    </div>

    <!-- プロジェクト一覧 -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <!-- グリッドビュー -->
        <div x-show="viewMode === 'grid'" class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6 p-6">
            @foreach($projects as $project)
            <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-all duration-300 project-card"
                 data-status="{{ $project['status'] }}" 
                 data-priority="{{ $project['priority'] }}" 
                 data-department="{{ $project['department'] }}">
                
                <!-- プロジェクトヘッダー -->
                <div class="flex items-start justify-between mb-4">
                    <div class="flex-1">
                        <h3 class="text-lg font-bold text-gray-900 mb-2">{{ $project['name'] }}</h3>
                        <div class="flex items-center space-x-2">
                            @php
                                $statusConfig = [
                                    'planning' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800', 'label' => '計画中'],
                                    'active' => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'label' => '進行中'],
                                    'completed' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-800', 'label' => '完了'],
                                    'on_hold' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'label' => '保留中']
                                ];
                                $priorityConfig = [
                                    'critical' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'label' => '緊急'],
                                    'high' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-800', 'label' => '高'],
                                    'medium' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800', 'label' => '中'],
                                    'low' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-800', 'label' => '低']
                                ];
                                $status = $statusConfig[$project['status']];
                                $priority = $priorityConfig[$project['priority']];
                            @endphp
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $status['bg'] }} {{ $status['text'] }}">
                                {{ $status['label'] }}
                            </span>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $priority['bg'] }} {{ $priority['text'] }}">
                                {{ $priority['label'] }}
                            </span>
                        </div>
                    </div>
                    <div class="text-right ml-4">
                        <div class="text-lg font-bold text-blue-600">{{ $project['progress'] }}%</div>
                        <div class="text-xs text-gray-600">進捗</div>
                    </div>
                </div>
                
                <!-- 進捗バー -->
                <div class="mb-4">
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="h-2 rounded-full transition-all duration-500 
                            @if($project['progress'] >= 80) bg-green-500
                            @elseif($project['progress'] >= 50) bg-blue-500
                            @elseif($project['progress'] >= 20) bg-yellow-500
                            @else bg-red-500
                            @endif
                        " style="width: {{ $project['progress'] }}%"></div>
                    </div>
                </div>
                
                <!-- プロジェクト詳細 -->
                <p class="text-sm text-gray-600 mb-4 line-clamp-2">{{ $project['description'] }}</p>
                
                <!-- オーナー情報 -->
                <div class="flex items-center mb-4">
                    <img src="https://ui-avatars.com/api/?name={{ urlencode($project['owner']['name']) }}&background=3b82f6&color=ffffff&size=32" 
                         alt="{{ $project['owner']['name'] }}" 
                         class="w-8 h-8 rounded-full mr-3">
                    <div>
                        <div class="text-sm font-medium text-gray-900">{{ $project['owner']['name'] }}</div>
                        <div class="text-xs text-gray-500">{{ $project['owner']['department'] }}</div>
                    </div>
                </div>
                
                <!-- プロジェクト情報 -->
                <div class="grid grid-cols-2 gap-3 mb-4 text-sm">
                    <div>
                        <span class="text-gray-500">期間:</span>
                        <div class="font-medium">{{ \Carbon\Carbon::parse($project['start_date'])->format('m/d') }} - {{ \Carbon\Carbon::parse($project['end_date'])->format('m/d') }}</div>
                    </div>
                    <div>
                        <span class="text-gray-500">チーム:</span>
                        <div class="font-medium">{{ $project['team_size'] }}人</div>
                    </div>
                    <div>
                        <span class="text-gray-500">予算:</span>
                        <div class="font-medium">{{ number_format($project['budget'] / 1000000, 0) }}M円</div>
                    </div>
                    <div>
                        <span class="text-gray-500">部署:</span>
                        <div class="font-medium">{{ $project['department'] }}</div>
                    </div>
                </div>
                
                <!-- 必要スキル -->
                <div class="mb-4">
                    <div class="text-sm text-gray-500 mb-2">必要スキル</div>
                    <div class="flex flex-wrap gap-1">
                        @foreach($project['required_skills'] as $index => $skill)
                            @if($index < 3)
                            <span class="inline-flex px-2 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded">
                                {{ $skill }}
                            </span>
                            @elseif($index === 3)
                            <span class="inline-flex px-2 py-1 text-xs font-medium bg-gray-200 text-gray-600 rounded">
                                +{{ count($project['required_skills']) - 3 }}
                            </span>
                            @break
                            @endif
                        @endforeach
                    </div>
                </div>
                
                <!-- アクションボタン -->
                <div class="flex items-center justify-between">
                    <button class="text-blue-600 hover:text-blue-800 font-medium text-sm transition-colors">
                        <i class="fas fa-eye mr-1"></i>
                        詳細
                    </button>
                    <button class="text-green-600 hover:text-green-800 font-medium text-sm transition-colors">
                        <i class="fas fa-users mr-1"></i>
                        チーム
                    </button>
                    <button class="text-purple-600 hover:text-purple-800 font-medium text-sm transition-colors">
                        <i class="fas fa-edit mr-1"></i>
                        編集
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
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">プロジェクト</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ステータス</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">進捗</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">オーナー</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">期間</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">予算</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">アクション</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($projects as $project)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-6 py-4">
                            <div>
                                <div class="text-sm font-medium text-gray-900">{{ $project['name'] }}</div>
                                <div class="text-sm text-gray-500">{{ Str::limit($project['description'], 60) }}</div>
                                <div class="flex items-center space-x-1 mt-1">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $priority['bg'] }} {{ $priority['text'] }}">
                                        {{ $priority['label'] }}
                                    </span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $status['bg'] }} {{ $status['text'] }}">
                                {{ $status['label'] }}
                            </span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <span class="text-sm font-medium text-gray-900 mr-2">{{ $project['progress'] }}%</span>
                                <div class="w-16 bg-gray-200 rounded-full h-2">
                                    <div class="h-2 rounded-full 
                                        @if($project['progress'] >= 80) bg-green-500
                                        @elseif($project['progress'] >= 50) bg-blue-500
                                        @elseif($project['progress'] >= 20) bg-yellow-500
                                        @else bg-red-500
                                        @endif
                                    " style="width: {{ $project['progress'] }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($project['owner']['name']) }}&background=3b82f6&color=ffffff&size=32" 
                                     alt="{{ $project['owner']['name'] }}" 
                                     class="w-8 h-8 rounded-full mr-3">
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $project['owner']['name'] }}</div>
                                    <div class="text-sm text-gray-500">{{ $project['owner']['department'] }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            <div>{{ \Carbon\Carbon::parse($project['start_date'])->format('Y/m/d') }}</div>
                            <div class="text-gray-500">{{ \Carbon\Carbon::parse($project['end_date'])->format('Y/m/d') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                            {{ number_format($project['budget'] / 1000000, 0) }}M円
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                            <button class="text-blue-600 hover:text-blue-900 transition-colors">詳細</button>
                            <button class="text-green-600 hover:text-green-900 transition-colors">チーム</button>
                            <button class="text-purple-600 hover:text-purple-900 transition-colors">編集</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
function projectManagement() {
    return {
        viewMode: 'grid',
        statusFilter: '',
        priorityFilter: '',
        departmentFilter: '',
        init() {
            console.log('Project Management initialized');
        }
    }
}
</script>
@endsection
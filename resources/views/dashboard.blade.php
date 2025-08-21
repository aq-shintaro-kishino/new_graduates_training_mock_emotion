@extends('layout')

@section('title', 'ダッシュボード | SkillShare Platform')
@section('page-title', 'ダッシュボード')
@section('page-description', '社内スキルの状況を一目で確認')

@section('content')
<div class="space-y-6">
    <!-- 統計カード -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-users text-blue-600"></i>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">総メンバー数</dt>
                        <dd class="text-2xl font-semibold text-gray-900">{{ $totalUsers ?? 127 }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-code text-green-600"></i>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">登録スキル数</dt>
                        <dd class="text-2xl font-semibold text-gray-900">{{ $totalSkills ?? 89 }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-purple-500">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-purple-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-project-diagram text-purple-600"></i>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">総プロジェクト数</dt>
                        <dd class="text-2xl font-semibold text-gray-900">{{ $totalProjects ?? 34 }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-orange-500">
            <div class="flex items-center">
                <div class="flex-shrink-0">
                    <div class="w-8 h-8 bg-orange-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-rocket text-orange-600"></i>
                    </div>
                </div>
                <div class="ml-5 w-0 flex-1">
                    <dl>
                        <dt class="text-sm font-medium text-gray-500 truncate">進行中プロジェクト</dt>
                        <dd class="text-2xl font-semibold text-gray-900">{{ $activeProjects ?? 12 }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- スキルカテゴリ分布 -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-chart-pie mr-2 text-blue-600"></i>
                スキルカテゴリ分布
            </h3>
            <div class="relative h-64">
                <canvas id="skillCategoryChart"></canvas>
            </div>
        </div>

        <!-- 人気スキルランキング -->
        <div class="bg-white rounded-lg shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
                <i class="fas fa-trophy mr-2 text-yellow-600"></i>
                人気スキルTOP10
            </h3>
            <div class="space-y-3">
                @foreach(['React', 'Python', 'Laravel', 'Docker', 'AWS', 'Vue.js', 'Node.js', 'Git', 'MySQL', 'TypeScript'] as $index => $skill)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center">
                        <span class="w-6 h-6 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-sm font-semibold mr-3">
                            {{ $index + 1 }}
                        </span>
                        <span class="font-medium">{{ $skill }}</span>
                    </div>
                    <div class="flex items-center">
                        <div class="w-20 bg-gray-200 rounded-full h-2 mr-3">
                            <div class="bg-blue-600 h-2 rounded-full" style="width: {{ 100 - ($index * 8) }}%"></div>
                        </div>
                        <span class="text-sm text-gray-600">{{ 45 - ($index * 3) }}人</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 最近のプロジェクト -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-clock mr-2 text-indigo-600"></i>
                最近のプロジェクト
            </h3>
            <a href="{{ route('projects.index') }}" class="text-blue-600 hover:text-blue-800 font-medium">
                すべて見る <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        
        <div class="overflow-hidden">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">プロジェクト名</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">オーナー</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ステータス</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">必要スキル</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">優先度</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach([
                        ['name' => 'ECサイトリニューアル', 'owner' => '田中花子', 'status' => 'active', 'skills' => ['React', 'Laravel'], 'priority' => 'high'],
                        ['name' => 'データ分析基盤構築', 'owner' => '佐藤次郎', 'status' => 'planning', 'skills' => ['Python', 'AWS'], 'priority' => 'medium'],
                        ['name' => 'モバイルアプリ開発', 'owner' => '鈴木三郎', 'status' => 'active', 'skills' => ['Flutter', 'Firebase'], 'priority' => 'high'],
                        ['name' => 'API基盤刷新', 'owner' => '高橋四郎', 'status' => 'completed', 'skills' => ['Node.js', 'Docker'], 'priority' => 'medium'],
                        ['name' => 'セキュリティ強化', 'owner' => '伊藤五郎', 'status' => 'on_hold', 'skills' => ['Security', 'Linux'], 'priority' => 'critical']
                    ] as $project)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-medium text-gray-900">{{ $project['name'] }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <img class="h-8 w-8 rounded-full" src="https://ui-avatars.com/api/?name={{ urlencode($project['owner']) }}&background=3b82f6&color=ffffff" alt="">
                                <div class="ml-3 text-sm text-gray-900">{{ $project['owner'] }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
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
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex flex-wrap gap-1">
                                @foreach($project['skills'] as $skill)
                                <span class="inline-flex px-2 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded">
                                    {{ $skill }}
                                </span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @php
                                $priorityColors = [
                                    'low' => 'bg-gray-100 text-gray-800',
                                    'medium' => 'bg-yellow-100 text-yellow-800',
                                    'high' => 'bg-orange-100 text-orange-800',
                                    'critical' => 'bg-red-100 text-red-800'
                                ];
                                $priorityLabels = [
                                    'low' => '低',
                                    'medium' => '中',
                                    'high' => '高',
                                    'critical' => '緊急'
                                ];
                            @endphp
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $priorityColors[$project['priority']] }}">
                                {{ $priorityLabels[$project['priority']] }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // スキルカテゴリ分布チャート
    const ctx = document.getElementById('skillCategoryChart').getContext('2d');
    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['フロントエンド', 'バックエンド', 'インフラ', 'データベース', 'デザイン', 'その他'],
            datasets: [{
                data: [25, 20, 15, 12, 8, 20],
                backgroundColor: [
                    '#3B82F6',
                    '#10B981',
                    '#8B5CF6',
                    '#F59E0B',
                    '#EF4444',
                    '#6B7280'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            }
        }
    });
});
</script>
@endsection
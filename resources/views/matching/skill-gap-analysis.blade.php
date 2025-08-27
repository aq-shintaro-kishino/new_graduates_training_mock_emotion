@extends('layout')

@section('title', 'スキルギャップ分析 | SkillShare Platform')
@section('page-title', 'スキルギャップ分析')
@section('page-description', '組織全体のスキル状況と市場トレンドを分析')

@section('content')
<div class="space-y-6" x-data="skillGapAnalysis()">
    <!-- 分析概要 -->
    <div class="bg-gradient-to-r from-red-600 to-orange-600 rounded-lg shadow-lg text-white p-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold mb-2">
                    <i class="fas fa-chart-line mr-2"></i>
                    組織スキルギャップ分析
                </h2>
                <p class="text-red-100">AI分析による組織の強み・弱みと改善提案</p>
            </div>
            <div class="text-right">
                <div class="text-3xl font-bold">{{ $departmentAnalysis->count() }}</div>
                <div class="text-sm text-red-200">分析部署数</div>
            </div>
        </div>
    </div>

    <!-- 組織全体サマリー -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
        @php
            $totalMembers = $departmentAnalysis->sum('total_members');
            $avgCoverage = $departmentAnalysis->avg('skill_coverage');
            $criticalGapsCount = $departmentAnalysis->sum(function($dept) { return count($dept['critical_gaps']); });
            $emergingSkillsCount = $departmentAnalysis->sum(function($dept) { return count($dept['emerging_skills']); });
        @endphp
        
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-users text-blue-600 text-lg"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">総メンバー数</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalMembers }}人</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-green-500">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-percentage text-green-600 text-lg"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">平均スキルカバレッジ</p>
                    <p class="text-2xl font-bold text-gray-900">{{ number_format($avgCoverage, 1) }}%</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-red-500">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-exclamation-triangle text-red-600 text-lg"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">緊急スキルギャップ</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $criticalGapsCount }}個</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-purple-500">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mr-4">
                    <i class="fas fa-rocket text-purple-600 text-lg"></i>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-600">新興スキル</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $emergingSkillsCount }}個</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 部署別分析 -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-indigo-500 to-purple-500 text-white">
            <h3 class="text-lg font-semibold">
                <i class="fas fa-building mr-2"></i>
                部署別スキル分析
            </h3>
            <p class="text-indigo-100 text-sm mt-1">各部署の詳細なスキル状況とリスク評価</p>
        </div>
        
        <div class="p-6">
            <div class="space-y-6">
                @foreach($departmentAnalysis as $dept)
                <div class="border border-gray-200 rounded-lg p-6 hover:shadow-md transition-shadow">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center">
                            <h4 class="text-xl font-bold text-gray-900 mr-4">{{ $dept['department'] }}</h4>
                            <span class="inline-flex px-3 py-1 text-sm font-medium rounded-full 
                                @if($dept['risk_level'] === 'low') bg-green-100 text-green-800
                                @elseif($dept['risk_level'] === 'medium') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800
                                @endif
                            ">
                                リスク: {{ $dept['risk_level'] === 'low' ? '低' : ($dept['risk_level'] === 'medium' ? '中' : '高') }}
                            </span>
                        </div>
                        <div class="text-right">
                            <div class="text-lg font-bold text-gray-900">{{ $dept['total_members'] }}人</div>
                            <div class="text-sm text-gray-600">総メンバー数</div>
                        </div>
                    </div>
                    
                    <!-- スキルカバレッジ -->
                    <div class="mb-6">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-sm font-medium text-gray-700">スキルカバレッジ</span>
                            <span class="text-sm font-bold 
                                @if($dept['skill_coverage'] >= 80) text-green-600
                                @elseif($dept['skill_coverage'] >= 60) text-yellow-600
                                @else text-red-600
                                @endif
                            ">{{ $dept['skill_coverage'] }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="h-3 rounded-full transition-all duration-500
                                @if($dept['skill_coverage'] >= 80) bg-green-500
                                @elseif($dept['skill_coverage'] >= 60) bg-yellow-500
                                @else bg-red-500
                                @endif
                            " style="width: {{ $dept['skill_coverage'] }}%"></div>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- 緊急スキルギャップ -->
                        <div class="bg-red-50 p-4 rounded-lg">
                            <h5 class="font-semibold text-red-800 mb-3 flex items-center">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                緊急スキルギャップ
                            </h5>
                            <div class="space-y-2">
                                @foreach($dept['critical_gaps'] as $skill)
                                <div class="flex items-center justify-between p-2 bg-red-100 rounded">
                                    <span class="text-sm font-medium text-red-800">{{ $skill }}</span>
                                    <span class="inline-flex px-2 py-1 text-xs bg-red-200 text-red-800 rounded-full">
                                        優先度: 高
                                    </span>
                                </div>
                                @endforeach
                            </div>
                            <div class="mt-3">
                                <button class="text-sm bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded transition-colors">
                                    <i class="fas fa-plus mr-1"></i>
                                    緊急採用計画
                                </button>
                            </div>
                        </div>
                        
                        <!-- 新興スキル -->
                        <div class="bg-green-50 p-4 rounded-lg">
                            <h5 class="font-semibold text-green-800 mb-3 flex items-center">
                                <i class="fas fa-seedling mr-2"></i>
                                新興・成長スキル
                            </h5>
                            <div class="space-y-2">
                                @foreach($dept['emerging_skills'] as $skill)
                                <div class="flex items-center justify-between p-2 bg-green-100 rounded">
                                    <span class="text-sm font-medium text-green-800">{{ $skill }}</span>
                                    <span class="inline-flex px-2 py-1 text-xs bg-green-200 text-green-800 rounded-full">
                                        成長中
                                    </span>
                                </div>
                                @endforeach
                            </div>
                            <div class="mt-3">
                                <button class="text-sm bg-green-600 hover:bg-green-700 text-white px-3 py-1 rounded transition-colors">
                                    <i class="fas fa-chart-line mr-1"></i>
                                    成長計画
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- 市場トレンド分析 -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-6">
            <i class="fas fa-globe mr-2 text-blue-600"></i>
            市場トレンド＆需要分析
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($marketTrends as $trend)
            <div class="bg-gradient-to-br from-blue-50 to-indigo-50 p-6 rounded-lg border border-blue-200">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="font-bold text-gray-900">{{ $trend['skill'] }}</h4>
                    <span class="text-2xl font-bold text-green-600">{{ $trend['growth'] }}</span>
                </div>
                
                <div class="mb-4">
                    <div class="text-sm text-gray-600 mb-1">市場需要</div>
                    @php
                        $demandColors = [
                            'very_high' => 'from-red-500 to-red-400',
                            'high' => 'from-orange-500 to-orange-400',
                            'medium' => 'from-yellow-500 to-yellow-400'
                        ];
                        $demandLabels = [
                            'very_high' => '非常に高い',
                            'high' => '高い', 
                            'medium' => '普通'
                        ];
                    @endphp
                    <div class="flex items-center">
                        <div class="flex-1 bg-gray-200 rounded-full h-2 mr-3">
                            <div class="bg-gradient-to-r {{ $demandColors[$trend['demand']] }} h-2 rounded-full" 
                                 style="width: {{ $trend['demand'] === 'very_high' ? '100%' : ($trend['demand'] === 'high' ? '75%' : '50%') }}"></div>
                        </div>
                        <span class="text-xs font-medium text-gray-700">{{ $demandLabels[$trend['demand']] }}</span>
                    </div>
                </div>
                
                <div class="space-y-2">
                    <button class="w-full bg-blue-600 hover:bg-blue-700 text-white px-3 py-2 text-sm rounded transition-colors">
                        <i class="fas fa-search mr-1"></i>
                        詳細分析
                    </button>
                    <button class="w-full bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-2 text-sm rounded transition-colors">
                        <i class="fas fa-plus mr-1"></i>
                        学習計画に追加
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- AI提案・アクションプラン -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-robot mr-2 text-purple-600"></i>
            AI 提案アクションプラン
        </h3>
        
        <div class="bg-gradient-to-r from-purple-50 to-blue-50 border-l-4 border-purple-500 p-6 rounded-r-lg">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="text-center">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">緊急対応必要</h4>
                    <p class="text-sm text-gray-600 mb-3">AWS、Kubernetes スキルの緊急確保が必要</p>
                    <button class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 text-sm rounded transition-colors">
                        緊急採用開始
                    </button>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-graduation-cap text-yellow-600 text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">社内育成推奨</h4>
                    <p class="text-sm text-gray-600 mb-3">Python、Machine Learning の社内トレーニング実施</p>
                    <button class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 text-sm rounded transition-colors">
                        研修計画作成
                    </button>
                </div>
                
                <div class="text-center">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-3">
                        <i class="fas fa-chart-line text-green-600 text-xl"></i>
                    </div>
                    <h4 class="font-semibold text-gray-900 mb-2">将来投資</h4>
                    <p class="text-sm text-gray-600 mb-3">AI/ML、Cloud Native 分野への戦略的投資</p>
                    <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 text-sm rounded transition-colors">
                        投資計画策定
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- 詳細レポート -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-file-alt mr-2 text-gray-600"></i>
                分析レポート出力
            </h3>
            <div class="space-x-2">
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded transition-colors">
                    <i class="fas fa-download mr-2"></i>
                    PDF出力
                </button>
                <button class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded transition-colors">
                    <i class="fas fa-table mr-2"></i>
                    Excel出力
                </button>
            </div>
        </div>
        
        <div class="text-sm text-gray-600 bg-gray-50 p-4 rounded-lg">
            <p><strong>分析データ:</strong> 最終更新 {{ now()->format('Y年m月d日 H:i') }} | 
            データソース: 社内DB、市場調査、AI予測モデル | 
            信頼度: 92.7% | 
            次回更新予定: {{ now()->addWeek()->format('Y年m月d日') }}</p>
        </div>
    </div>
</div>

<script>
function skillGapAnalysis() {
    return {
        init() {
            console.log('Skill Gap Analysis initialized');
        }
    }
}
</script>
@endsection
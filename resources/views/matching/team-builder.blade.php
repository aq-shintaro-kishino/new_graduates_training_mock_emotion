@extends('layout')

@section('title', 'AI チーム編成エンジン | SkillShare Platform')
@section('page-title', 'AI チーム編成エンジン')
@section('page-description', '機械学習でプロジェクトに最適なチームを自動編成')

@section('content')
<div class="space-y-6" x-data="teamBuilder()">
    <!-- プロジェクト要件 -->
    <div class="bg-gradient-to-r from-purple-600 to-blue-600 rounded-lg shadow-lg text-white p-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold mb-2">
                    <i class="fas fa-robot mr-2"></i>
                    AI チーム編成エンジン
                </h2>
                <p class="text-purple-100">機械学習アルゴリズムが最適なチーム構成を提案します</p>
            </div>
            <div class="text-right">
                <div class="text-3xl font-bold">{{ $recommendedTeam->count() }}</div>
                <div class="text-sm text-purple-200">推奨メンバー</div>
            </div>
        </div>
    </div>

    <!-- プロジェクト詳細 -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-project-diagram mr-2 text-blue-600"></i>
            プロジェクト要件
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-blue-50 p-4 rounded-lg">
                <h4 class="font-semibold text-blue-800 mb-2">{{ $projectRequirements['project_name'] }}</h4>
                <div class="text-sm text-blue-600">
                    <p><i class="fas fa-users mr-1"></i> チームサイズ: {{ $projectRequirements['team_size'] }}人</p>
                    <p><i class="fas fa-clock mr-1"></i> 期間: {{ $projectRequirements['duration'] }}</p>
                    <p><i class="fas fa-flag mr-1"></i> 優先度: 
                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                            {{ $projectRequirements['priority'] === 'high' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $projectRequirements['priority'] === 'high' ? '高' : '中' }}
                        </span>
                    </p>
                </div>
            </div>
            
            <div class="bg-green-50 p-4 rounded-lg col-span-3">
                <h4 class="font-semibold text-green-800 mb-2">必要スキル</h4>
                <div class="flex flex-wrap gap-2">
                    @foreach($projectRequirements['required_skills'] as $skill)
                    <span class="inline-flex px-3 py-1 text-sm font-medium bg-green-200 text-green-800 rounded-full">
                        <i class="fas fa-code mr-1"></i>{{ $skill }}
                    </span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- AI推奨チーム -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-green-500 to-teal-500 text-white">
            <h3 class="text-lg font-semibold">
                <i class="fas fa-magic mr-2"></i>
                AI 推奨チーム編成
            </h3>
            <p class="text-green-100 text-sm mt-1">総合マッチ度: <span class="font-bold">91.2%</span> | 成功予測率: <span class="font-bold">94%</span></p>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-6 mb-6">
                @foreach($recommendedTeam as $member)
                <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-all duration-300 relative">
                    <!-- スキルマッチ度インジケーター -->
                    <div class="absolute top-0 right-0 bg-gradient-to-l 
                        @if($member['skill_match'] >= 90) from-green-500 to-green-400
                        @elseif($member['skill_match'] >= 80) from-blue-500 to-blue-400
                        @else from-yellow-500 to-yellow-400
                        @endif
                        text-white px-3 py-1 rounded-bl-lg">
                        <span class="text-sm font-bold">{{ $member['skill_match'] }}%</span>
                    </div>
                    
                    <div class="flex items-center mb-4">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($member['member']) }}&background=3b82f6&color=ffffff&size=60" 
                             alt="{{ $member['member'] }}" 
                             class="w-15 h-15 rounded-full border-2 border-gray-200 mr-4">
                        <div>
                            <h4 class="text-lg font-bold text-gray-900">{{ $member['member'] }}</h4>
                            <p class="text-sm text-gray-600">{{ $member['role'] }}</p>
                            <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full 
                                @if($member['experience_level'] === 'senior') bg-purple-100 text-purple-800
                                @else bg-blue-100 text-blue-800
                                @endif
                            ">
                                {{ $member['experience_level'] === 'senior' ? 'シニア' : 'ミドル' }}
                            </span>
                        </div>
                    </div>
                    
                    <!-- スキル -->
                    <div class="mb-4">
                        <h5 class="text-sm font-semibold text-gray-700 mb-2">保有スキル</h5>
                        <div class="flex flex-wrap gap-1">
                            @foreach($member['skills'] as $skill)
                            <span class="inline-flex px-2 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded">
                                {{ $skill }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- 評価指標 -->
                    <div class="space-y-3">
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="text-gray-600">スキルマッチ度</span>
                                <span class="font-semibold text-blue-600">{{ $member['skill_match'] }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $member['skill_match'] }}%"></div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="text-gray-600">稼働率</span>
                                <span class="font-semibold text-green-600">{{ $member['availability'] }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-green-600 h-2 rounded-full" style="width: {{ $member['availability'] }}%"></div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="flex items-center justify-between text-sm mb-1">
                                <span class="text-gray-600">チーム適合性</span>
                                <span class="font-semibold text-purple-600">{{ $member['team_fit_score'] }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-purple-600 h-2 rounded-full" style="width: {{ $member['team_fit_score'] }}%"></div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- アクションボタン -->
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <button class="w-full bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors text-sm">
                            <i class="fas fa-user-plus mr-2"></i>
                            チームに追加
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
            
            <!-- チーム統計 -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-chart-bar mr-2"></i>
                    チーム統計
                </h4>
                
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-blue-600">91.2%</div>
                        <div class="text-sm text-gray-600">平均スキルマッチ</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-green-600">76%</div>
                        <div class="text-sm text-gray-600">平均稼働率</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-purple-600">87.2%</div>
                        <div class="text-sm text-gray-600">チーム適合性</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-orange-600">94%</div>
                        <div class="text-sm text-gray-600">成功予測率</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- 代替メンバー -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-exchange-alt mr-2 text-orange-600"></i>
            代替メンバー候補
        </h3>
        
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">メンバー</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">役割</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">スキルマッチ</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">アクション</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($alternativeMembers as $alt)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($alt['member']) }}&background=6b7280&color=ffffff&size=40" 
                                     alt="{{ $alt['member'] }}" 
                                     class="w-10 h-10 rounded-full mr-3">
                                <div class="text-sm font-medium text-gray-900">{{ $alt['member'] }}</div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $alt['role'] }}</td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center">
                                <span class="text-sm font-medium text-gray-900 mr-2">{{ $alt['skill_match'] }}%</span>
                                <div class="w-16 bg-gray-200 rounded-full h-2">
                                    <div class="bg-gray-600 h-2 rounded-full" style="width: {{ $alt['skill_match'] }}%"></div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                            <button class="text-blue-600 hover:text-blue-900 mr-3">検討</button>
                            <button class="text-green-600 hover:text-green-900">追加</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- AIの提案理由 -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-lightbulb mr-2 text-yellow-600"></i>
            AI の提案理由
        </h3>
        
        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 mb-4">
            <div class="flex">
                <div class="flex-shrink-0">
                    <i class="fas fa-info-circle text-blue-500"></i>
                </div>
                <div class="ml-3">
                    <p class="text-sm text-blue-700">
                        このチーム編成は以下の要因で最適化されています：
                    </p>
                    <ul class="mt-2 text-sm text-blue-700 list-disc list-inside space-y-1">
                        <li>必要スキルの完全カバレッジ (100%)</li>
                        <li>経験レベルのバランス (シニア60%, ミドル40%)</li>
                        <li>過去のプロジェクト成功率データを考慮</li>
                        <li>メンバー間の相性・協働履歴を分析</li>
                        <li>各メンバーの現在の稼働状況を最適化</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="flex items-center justify-between">
            <div class="text-sm text-gray-600">
                分析処理時間: 0.023秒 | 考慮された要因: 247個 | 信頼度: 94.3%
            </div>
            <button class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg transition-colors">
                <i class="fas fa-check mr-2"></i>
                このチーム構成を確定
            </button>
        </div>
    </div>
</div>

<script>
function teamBuilder() {
    return {
        init() {
            console.log('Team Builder AI initialized');
        }
    }
}
</script>
@endsection
@extends('layout')

@section('title', 'AI スキル推奨システム | SkillShare Platform')
@section('page-title', 'AI スキル推奨システム')
@section('page-description', 'あなたのスキルに基づいた次のキャリアステップを提案')

@section('content')
<div class="space-y-6" x-data="recommendationSystem()">
    <!-- 現在のスキルプロフィール -->
    <div class="bg-gradient-to-r from-blue-600 to-purple-600 rounded-lg shadow-lg text-white p-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold mb-2">
                    <i class="fas fa-brain mr-2"></i>
                    AI が分析したあなたのスキルプロフィール
                </h2>
                <p class="text-blue-100">現在のスキルレベルから最適な学習パスを提案します</p>
            </div>
            <div class="text-right">
                <div class="text-3xl font-bold">{{ count($userSkills) }}</div>
                <div class="text-sm text-blue-200">保有スキル数</div>
            </div>
        </div>
        
        <div class="mt-4 flex flex-wrap gap-2">
            @foreach($userSkills as $skill)
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-white bg-opacity-20">
                <i class="fas fa-star mr-1"></i>
                {{ $skill }}
            </span>
            @endforeach
        </div>
    </div>

    <!-- スキルギャップ分析 -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-chart-gap mr-2 text-red-600"></i>
            スキルギャップ分析
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="border-l-4 border-red-500 bg-red-50 p-4 rounded-r-lg">
                <h4 class="font-semibold text-red-800 mb-2">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    緊急 (Critical)
                </h4>
                <div class="space-y-1">
                    @foreach($skillGaps['critical'] as $skill)
                    <span class="inline-block px-2 py-1 text-xs bg-red-200 text-red-800 rounded mr-1">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>
            
            <div class="border-l-4 border-yellow-500 bg-yellow-50 p-4 rounded-r-lg">
                <h4 class="font-semibold text-yellow-800 mb-2">
                    <i class="fas fa-clock mr-1"></i>
                    重要 (Important)
                </h4>
                <div class="space-y-1">
                    @foreach($skillGaps['important'] as $skill)
                    <span class="inline-block px-2 py-1 text-xs bg-yellow-200 text-yellow-800 rounded mr-1">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>
            
            <div class="border-l-4 border-green-500 bg-green-50 p-4 rounded-r-lg">
                <h4 class="font-semibold text-green-800 mb-2">
                    <i class="fas fa-thumbs-up mr-1"></i>
                    推奨 (Nice to have)
                </h4>
                <div class="space-y-1">
                    @foreach($skillGaps['nice_to_have'] as $skill)
                    <span class="inline-block px-2 py-1 text-xs bg-green-200 text-green-800 rounded mr-1">{{ $skill }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- AI推奨スキル -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-gradient-to-r from-purple-500 to-pink-500 text-white">
            <h3 class="text-lg font-semibold">
                <i class="fas fa-magic mr-2"></i>
                AI パワード スキル推奨
            </h3>
            <p class="text-purple-100 text-sm mt-1">機械学習アルゴリズムがあなたに最適なスキルを厳選</p>
        </div>
        
        <div class="p-6">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                @foreach($recommendations as $recommendation)
                <div class="border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-all duration-300 relative overflow-hidden">
                    <!-- 信頼度インジケーター -->
                    <div class="absolute top-0 right-0 bg-gradient-to-l 
                        @if($recommendation['confidence'] >= 90) from-green-500 to-green-400
                        @elseif($recommendation['confidence'] >= 80) from-blue-500 to-blue-400
                        @else from-yellow-500 to-yellow-400
                        @endif
                        text-white px-3 py-1 rounded-bl-lg">
                        <span class="text-sm font-bold">{{ $recommendation['confidence'] }}%</span>
                    </div>
                    
                    <div class="mb-4">
                        <h4 class="text-xl font-bold text-gray-900 mb-2">{{ $recommendation['skill'] }}</h4>
                        <span class="inline-flex px-3 py-1 text-sm font-medium rounded-full 
                            @php
                                $categoryColors = [
                                    'フロントエンド' => 'bg-blue-100 text-blue-800',
                                    'バックエンド' => 'bg-green-100 text-green-800',
                                    'インフラ' => 'bg-purple-100 text-purple-800',
                                    'モバイル' => 'bg-pink-100 text-pink-800'
                                ];
                                echo $categoryColors[$recommendation['category']] ?? 'bg-gray-100 text-gray-800';
                            @endphp
                        ">
                            {{ $recommendation['category'] }}
                        </span>
                    </div>
                    
                    <p class="text-gray-600 mb-4">{{ $recommendation['reason'] }}</p>
                    
                    <!-- 学習パス -->
                    <div class="mb-4">
                        <h5 class="text-sm font-semibold text-gray-800 mb-2">
                            <i class="fas fa-route mr-1"></i>
                            推奨学習パス
                        </h5>
                        <div class="flex flex-wrap gap-1">
                            @foreach($recommendation['learning_path'] as $index => $step)
                            <div class="flex items-center">
                                <span class="inline-flex items-center px-2 py-1 text-xs font-medium bg-gray-100 text-gray-700 rounded">
                                    {{ $index + 1 }}. {{ $step }}
                                </span>
                                @if($index < count($recommendation['learning_path']) - 1)
                                <i class="fas fa-arrow-right text-gray-400 mx-1 text-xs"></i>
                                @endif
                            </div>
                            @endforeach
                        </div>
                    </div>
                    
                    <!-- 統計情報 -->
                    <div class="grid grid-cols-2 gap-4 mb-4 p-3 bg-gray-50 rounded-lg">
                        <div class="text-center">
                            <div class="text-lg font-bold text-blue-600">{{ $recommendation['estimated_time'] }}</div>
                            <div class="text-xs text-gray-600">予想学習期間</div>
                        </div>
                        <div class="text-center">
                            <div class="text-lg font-bold text-green-600">{{ $recommendation['mentors_available'] }}人</div>
                            <div class="text-xs text-gray-600">利用可能メンター</div>
                        </div>
                    </div>
                    
                    <!-- 市場需要 -->
                    <div class="mb-4">
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-600">市場需要</span>
                            @php
                                $demandColors = [
                                    'very_high' => 'bg-red-500',
                                    'high' => 'bg-orange-500',
                                    'medium' => 'bg-yellow-500',
                                    'low' => 'bg-gray-500'
                                ];
                                $demandLabels = [
                                    'very_high' => '非常に高い',
                                    'high' => '高い',
                                    'medium' => '普通',
                                    'low' => '低い'
                                ];
                                $demandWidth = [
                                    'very_high' => '100%',
                                    'high' => '75%',
                                    'medium' => '50%',
                                    'low' => '25%'
                                ];
                            @endphp
                            <span class="font-semibold">{{ $demandLabels[$recommendation['job_demand']] }}</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                            <div class="{{ $demandColors[$recommendation['job_demand']] }} h-2 rounded-full transition-all duration-500" 
                                 style="width: {{ $demandWidth[$recommendation['job_demand']] }}"></div>
                        </div>
                    </div>
                    
                    <!-- アクションボタン -->
                    <div class="flex items-center justify-between">
                        <button class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors mr-2">
                            <i class="fas fa-play mr-2"></i>
                            学習を開始
                        </button>
                        <button class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2 rounded-lg transition-colors ml-2">
                            <i class="fas fa-bookmark mr-2"></i>
                            後で確認
                        </button>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- キャリアロードマップ -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-road mr-2 text-indigo-600"></i>
            AI が提案するキャリアロードマップ
        </h3>
        
        <div class="relative">
            <!-- タイムライン -->
            <div class="absolute left-8 top-0 bottom-0 w-0.5 bg-gray-300"></div>
            
            <div class="space-y-8">
                @foreach([
                    ['period' => '現在', 'skills' => $userSkills, 'status' => 'current'],
                    ['period' => '3ヶ月後', 'skills' => ['Next.js', 'GraphQL'], 'status' => 'next'],
                    ['period' => '6ヶ月後', 'skills' => ['AWS Lambda', 'React Native'], 'status' => 'future'],
                    ['period' => '1年後', 'skills' => ['AI/ML', 'Cloud Architecture'], 'status' => 'goal']
                ] as $milestone)
                <div class="relative flex items-center">
                    <div class="flex-shrink-0 w-16 h-16 rounded-full flex items-center justify-center
                        @if($milestone['status'] === 'current') bg-green-500 text-white
                        @elseif($milestone['status'] === 'next') bg-blue-500 text-white
                        @elseif($milestone['status'] === 'future') bg-purple-500 text-white
                        @else bg-gold-500 text-white
                        @endif
                    ">
                        @if($milestone['status'] === 'current')
                        <i class="fas fa-check"></i>
                        @elseif($milestone['status'] === 'next')
                        <i class="fas fa-play"></i>
                        @elseif($milestone['status'] === 'future')
                        <i class="fas fa-clock"></i>
                        @else
                        <i class="fas fa-trophy"></i>
                        @endif
                    </div>
                    
                    <div class="ml-6 flex-1">
                        <h4 class="text-lg font-semibold text-gray-900">{{ $milestone['period'] }}</h4>
                        <div class="flex flex-wrap gap-1 mt-2">
                            @foreach($milestone['skills'] as $skill)
                            <span class="inline-flex px-2 py-1 text-xs font-medium 
                                @if($milestone['status'] === 'current') bg-green-100 text-green-800
                                @elseif($milestone['status'] === 'next') bg-blue-100 text-blue-800
                                @elseif($milestone['status'] === 'future') bg-purple-100 text-purple-800
                                @else bg-yellow-100 text-yellow-800
                                @endif
                                rounded">
                                {{ $skill }}
                            </span>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

<script>
function recommendationSystem() {
    return {
        init() {
            console.log('AI Recommendation System initialized');
        }
    }
}
</script>
@endsection
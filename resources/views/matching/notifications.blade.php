@extends('layout')

@section('title', 'リアルタイム通知センター | SkillShare Platform')
@section('page-title', 'リアルタイム通知センター')
@section('page-description', 'AIによる自動通知とアラートシステム')

@section('content')
<div class="space-y-6" x-data="notificationCenter()">
    <!-- 通知統計 -->
    <div class="bg-gradient-to-r from-indigo-600 to-purple-600 rounded-lg shadow-lg text-white p-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold mb-2">
                    <i class="fas fa-bell mr-2"></i>
                    リアルタイム通知センター
                </h2>
                <p class="text-indigo-100">AI がリアルタイムで重要な情報をお届けします</p>
            </div>
            <div class="text-right">
                <div class="text-3xl font-bold">{{ $notifications->count() }}</div>
                <div class="text-sm text-indigo-200">未読通知</div>
            </div>
        </div>
    </div>

    <!-- 通知フィルター -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-800">
                <i class="fas fa-filter mr-2 text-blue-600"></i>
                通知フィルター
            </h3>
            <button @click="markAllAsRead()" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                <i class="fas fa-check-double mr-1"></i>
                すべて既読にする
            </button>
        </div>
        
        <div class="flex flex-wrap gap-2">
            <button @click="activeFilter = 'all'" 
                    :class="activeFilter === 'all' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700'"
                    class="px-4 py-2 rounded-lg transition-colors text-sm">
                すべて ({{ $notifications->count() }})
            </button>
            <button @click="activeFilter = 'skill_match'" 
                    :class="activeFilter === 'skill_match' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700'"
                    class="px-4 py-2 rounded-lg transition-colors text-sm">
                <i class="fas fa-code mr-1"></i>
                スキルマッチ ({{ $notifications->where('type', 'skill_match')->count() }})
            </button>
            <button @click="activeFilter = 'mentor_request'" 
                    :class="activeFilter === 'mentor_request' ? 'bg-yellow-600 text-white' : 'bg-gray-200 text-gray-700'"
                    class="px-4 py-2 rounded-lg transition-colors text-sm">
                <i class="fas fa-graduation-cap mr-1"></i>
                メンター ({{ $notifications->where('type', 'mentor_request')->count() }})
            </button>
            <button @click="activeFilter = 'team_formation'" 
                    :class="activeFilter === 'team_formation' ? 'bg-purple-600 text-white' : 'bg-gray-200 text-gray-700'"
                    class="px-4 py-2 rounded-lg transition-colors text-sm">
                <i class="fas fa-users mr-1"></i>
                チーム編成 ({{ $notifications->where('type', 'team_formation')->count() }})
            </button>
            <button @click="activeFilter = 'skill_recommendation'" 
                    :class="activeFilter === 'skill_recommendation' ? 'bg-indigo-600 text-white' : 'bg-gray-200 text-gray-700'"
                    class="px-4 py-2 rounded-lg transition-colors text-sm">
                <i class="fas fa-lightbulb mr-1"></i>
                AI推奨 ({{ $notifications->where('type', 'skill_recommendation')->count() }})
            </button>
        </div>
    </div>

    <!-- 通知リスト -->
    <div class="bg-white rounded-lg shadow-sm overflow-hidden">
        <div class="divide-y divide-gray-200">
            @foreach($notifications as $notification)
            <div class="p-6 hover:bg-gray-50 transition-colors notification-item" 
                 data-type="{{ $notification['type'] }}"
                 x-show="activeFilter === 'all' || activeFilter === '{{ $notification['type'] }}'">
                
                <div class="flex items-start space-x-4">
                    <!-- アイコン -->
                    <div class="flex-shrink-0">
                        @php
                            $iconConfig = [
                                'skill_match' => ['icon' => 'fas fa-code', 'bg' => 'bg-green-100', 'text' => 'text-green-600'],
                                'mentor_request' => ['icon' => 'fas fa-graduation-cap', 'bg' => 'bg-yellow-100', 'text' => 'text-yellow-600'],
                                'skill_recommendation' => ['icon' => 'fas fa-lightbulb', 'bg' => 'bg-indigo-100', 'text' => 'text-indigo-600'],
                                'team_formation' => ['icon' => 'fas fa-users', 'bg' => 'bg-purple-100', 'text' => 'text-purple-600']
                            ];
                            $config = $iconConfig[$notification['type']] ?? ['icon' => 'fas fa-info', 'bg' => 'bg-gray-100', 'text' => 'text-gray-600'];
                        @endphp
                        <div class="w-12 h-12 {{ $config['bg'] }} rounded-full flex items-center justify-center">
                            <i class="{{ $config['icon'] }} {{ $config['text'] }} text-lg"></i>
                        </div>
                    </div>
                    
                    <!-- 通知内容 -->
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-2">
                            <h4 class="text-lg font-semibold text-gray-900">{{ $notification['title'] }}</h4>
                            <div class="flex items-center space-x-2">
                                <!-- 優先度インジケーター -->
                                @php
                                    $priorityConfig = [
                                        'high' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'label' => '高'],
                                        'medium' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800', 'label' => '中'],
                                        'low' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-800', 'label' => '低']
                                    ];
                                    $priority = $priorityConfig[$notification['priority']] ?? $priorityConfig['low'];
                                @endphp
                                <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $priority['bg'] }} {{ $priority['text'] }}">
                                    優先度: {{ $priority['label'] }}
                                </span>
                                
                                <!-- 時間表示 -->
                                <span class="text-sm text-gray-500">
                                    {{ $notification['timestamp']->diffForHumans() }}
                                </span>
                            </div>
                        </div>
                        
                        <p class="text-gray-700 mb-4">{{ $notification['message'] }}</p>
                        
                        <!-- アクションボタン -->
                        <div class="flex items-center space-x-3">
                            <a href="{{ $notification['action_url'] }}" 
                               class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                                <i class="fas fa-external-link-alt mr-2"></i>
                                詳細を確認
                            </a>
                            
                            <button class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-medium rounded-lg transition-colors">
                                <i class="fas fa-check mr-2"></i>
                                既読にする
                            </button>
                            
                            @if($notification['type'] === 'mentor_request')
                            <button class="inline-flex items-center px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors">
                                <i class="fas fa-handshake mr-2"></i>
                                メンターを承諾
                            </button>
                            @endif
                            
                            @if($notification['type'] === 'skill_recommendation')
                            <button class="inline-flex items-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors">
                                <i class="fas fa-bookmark mr-2"></i>
                                学習リストに追加
                            </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- 通知設定 -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-cog mr-2 text-gray-600"></i>
            通知設定
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="space-y-4">
                <h4 class="font-medium text-gray-900">通知タイプ</h4>
                
                <div class="space-y-3">
                    <label class="flex items-center">
                        <input type="checkbox" checked class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-700">スキルマッチング通知</span>
                    </label>
                    
                    <label class="flex items-center">
                        <input type="checkbox" checked class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-700">メンター依頼通知</span>
                    </label>
                    
                    <label class="flex items-center">
                        <input type="checkbox" checked class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-700">AI スキル推奨通知</span>
                    </label>
                    
                    <label class="flex items-center">
                        <input type="checkbox" checked class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-700">チーム編成通知</span>
                    </label>
                </div>
            </div>
            
            <div class="space-y-4">
                <h4 class="font-medium text-gray-900">配信方法</h4>
                
                <div class="space-y-3">
                    <label class="flex items-center">
                        <input type="checkbox" checked class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-700">ブラウザ通知</span>
                    </label>
                    
                    <label class="flex items-center">
                        <input type="checkbox" checked class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-700">メール通知</span>
                    </label>
                    
                    <label class="flex items-center">
                        <input type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-700">Slack通知</span>
                    </label>
                    
                    <label class="flex items-center">
                        <input type="checkbox" class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                        <span class="ml-2 text-sm text-gray-700">モバイルプッシュ通知</span>
                    </label>
                </div>
            </div>
        </div>
        
        <div class="mt-6 pt-6 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <div>
                    <h4 class="font-medium text-gray-900">通知頻度</h4>
                    <p class="text-sm text-gray-600">重要度に応じた通知配信頻度を設定</p>
                </div>
                <div class="flex items-center space-x-4">
                    <select class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="realtime">リアルタイム</option>
                        <option value="hourly">1時間毎</option>
                        <option value="daily">1日毎</option>
                        <option value="weekly">1週間毎</option>
                    </select>
                    <button class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors text-sm">
                        設定を保存
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- 通知統計 -->
    <div class="bg-white rounded-lg shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">
            <i class="fas fa-chart-bar mr-2 text-purple-600"></i>
            通知統計
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="text-center p-4 bg-green-50 rounded-lg">
                <div class="text-2xl font-bold text-green-600">{{ $notifications->where('type', 'skill_match')->count() }}</div>
                <div class="text-sm text-green-700">スキルマッチ</div>
            </div>
            <div class="text-center p-4 bg-yellow-50 rounded-lg">
                <div class="text-2xl font-bold text-yellow-600">{{ $notifications->where('type', 'mentor_request')->count() }}</div>
                <div class="text-sm text-yellow-700">メンター依頼</div>
            </div>
            <div class="text-center p-4 bg-indigo-50 rounded-lg">
                <div class="text-2xl font-bold text-indigo-600">{{ $notifications->where('type', 'skill_recommendation')->count() }}</div>
                <div class="text-sm text-indigo-700">AI推奨</div>
            </div>
            <div class="text-center p-4 bg-purple-50 rounded-lg">
                <div class="text-2xl font-bold text-purple-600">{{ $notifications->where('type', 'team_formation')->count() }}</div>
                <div class="text-sm text-purple-700">チーム編成</div>
            </div>
        </div>
    </div>
</div>

<script>
function notificationCenter() {
    return {
        activeFilter: 'all',
        init() {
            console.log('Notification Center initialized');
        },
        markAllAsRead() {
            // 全ての通知を既読にする処理
            alert('すべての通知を既読にしました');
        }
    }
}
</script>
@endsection
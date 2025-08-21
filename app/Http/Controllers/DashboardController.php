<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Skill;
use App\Models\Project;

class DashboardController extends Controller
{
    public function index()
    {
        // モックデータを使用（データベースが利用できない場合）
        $totalUsers = 127;
        $totalSkills = 89;
        $totalProjects = 34;
        $activeProjects = 12;
        
        $skillsByCategory = collect([
            ['category' => 'フロントエンド', 'count' => 25],
            ['category' => 'バックエンド', 'count' => 20],
            ['category' => 'インフラ', 'count' => 15],
            ['category' => 'データベース', 'count' => 12],
            ['category' => 'デザイン', 'count' => 8],
            ['category' => 'その他', 'count' => 20]
        ]);
            
        $topSkills = collect([
            ['name' => 'React', 'users_count' => 45],
            ['name' => 'Laravel', 'users_count' => 42],
            ['name' => 'Python', 'users_count' => 41],
            ['name' => 'MySQL', 'users_count' => 38],
            ['name' => 'Vue.js', 'users_count' => 35],
            ['name' => 'AWS', 'users_count' => 32],
            ['name' => 'Docker', 'users_count' => 29],
            ['name' => 'Node.js', 'users_count' => 27],
            ['name' => 'Git', 'users_count' => 25],
            ['name' => 'TypeScript', 'users_count' => 22]
        ]);
            
        $recentProjects = collect([
            ['name' => 'ECサイトリニューアル', 'owner' => ['name' => '田中花子']],
            ['name' => 'データ分析基盤構築', 'owner' => ['name' => '佐藤次郎']],
            ['name' => 'モバイルアプリ開発', 'owner' => ['name' => '鈴木三郎']],
            ['name' => 'API基盤刷新', 'owner' => ['name' => '高橋四郎']],
            ['name' => 'セキュリティ強化', 'owner' => ['name' => '伊藤五郎']]
        ]);

        return view('dashboard', compact(
            'totalUsers',
            'totalSkills', 
            'totalProjects',
            'activeProjects',
            'skillsByCategory',
            'topSkills',
            'recentProjects'
        ));
    }
}

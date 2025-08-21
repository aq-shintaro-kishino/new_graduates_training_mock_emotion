<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Skill;
use App\Models\Project;

class SearchController extends Controller
{
    public function skills(Request $request)
    {
        $skills = collect([
            ['id' => 1, 'name' => 'React', 'category' => 'フロントエンド', 'description' => 'モダンなUIライブラリ', 'users_count' => 45, 'level' => 'intermediate', 'projects_count' => 12],
            ['id' => 2, 'name' => 'Laravel', 'category' => 'バックエンド', 'description' => 'エレガントなPHPフレームワーク', 'users_count' => 38, 'level' => 'advanced', 'projects_count' => 8],
            ['id' => 3, 'name' => 'AWS', 'category' => 'インフラ', 'description' => 'クラウドコンピューティングサービス', 'users_count' => 32, 'level' => 'expert', 'projects_count' => 15],
            ['id' => 4, 'name' => 'Python', 'category' => 'バックエンド', 'description' => '汎用プログラミング言語', 'users_count' => 41, 'level' => 'intermediate', 'projects_count' => 18],
            ['id' => 5, 'name' => 'Docker', 'category' => 'インフラ', 'description' => 'コンテナ化技術', 'users_count' => 29, 'level' => 'advanced', 'projects_count' => 10],
            ['id' => 6, 'name' => 'Vue.js', 'category' => 'フロントエンド', 'description' => 'プログレッシブJavaScriptフレームワーク', 'users_count' => 35, 'level' => 'intermediate', 'projects_count' => 9],
            ['id' => 7, 'name' => 'MySQL', 'category' => 'データベース', 'description' => 'オープンソースリレーショナルデータベース', 'users_count' => 42, 'level' => 'intermediate', 'projects_count' => 20],
            ['id' => 8, 'name' => 'Figma', 'category' => 'デザイン', 'description' => 'クラウドベースUIデザインツール', 'users_count' => 18, 'level' => 'beginner', 'projects_count' => 6],
            ['id' => 9, 'name' => 'TypeScript', 'category' => 'フロントエンド', 'description' => 'JavaScript with static type definitions', 'users_count' => 28, 'level' => 'advanced', 'projects_count' => 11],
            ['id' => 10, 'name' => 'Node.js', 'category' => 'バックエンド', 'description' => 'サーバーサイドJavaScript実行環境', 'users_count' => 33, 'level' => 'intermediate', 'projects_count' => 14]
        ]);

        // フィルタリング処理
        if ($request->filled('category')) {
            $skills = $skills->where('category', $request->category);
        }
        
        if ($request->filled('level')) {
            $skills = $skills->where('level', $request->level);
        }
        
        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $skills = $skills->filter(function ($skill) use ($search) {
                return str_contains(strtolower($skill['name']), $search) || 
                       str_contains(strtolower($skill['description']), $search);
            });
        }

        // ソート処理
        $sortBy = $request->get('sort', 'name');
        $sortOrder = $request->get('order', 'asc');
        
        $skills = $skills->sortBy($sortBy, SORT_REGULAR, $sortOrder === 'desc');

        $categories = ['フロントエンド', 'バックエンド', 'インフラ', 'データベース', 'デザイン'];
        $levels = ['beginner' => '初級', 'intermediate' => '中級', 'advanced' => '上級', 'expert' => 'エキスパート'];

        return view('search.skills', compact('skills', 'categories', 'levels'));
    }

    public function members(Request $request)
    {
        $members = collect([
            ['id' => 1, 'name' => '山田太郎', 'department' => '開発部', 'position' => 'シニアエンジニア', 'skills' => ['React', 'Node.js', 'AWS'], 'experience' => 5, 'projects' => 12, 'mentor' => true],
            ['id' => 2, 'name' => '田中花子', 'department' => 'デザイン部', 'position' => 'UIデザイナー', 'skills' => ['Figma', 'React', 'CSS'], 'experience' => 3, 'projects' => 8, 'mentor' => false],
            ['id' => 3, 'name' => '佐藤次郎', 'department' => 'データ部', 'position' => 'データサイエンティスト', 'skills' => ['Python', 'MySQL', 'AWS'], 'experience' => 4, 'projects' => 15, 'mentor' => true],
            ['id' => 4, 'name' => '鈴木三郎', 'department' => '開発部', 'position' => 'フロントエンドエンジニア', 'skills' => ['Vue.js', 'TypeScript', 'Docker'], 'experience' => 2, 'projects' => 6, 'mentor' => false],
            ['id' => 5, 'name' => '高橋四郎', 'department' => 'インフラ部', 'position' => 'インフラエンジニア', 'skills' => ['AWS', 'Docker', 'Laravel'], 'experience' => 6, 'projects' => 20, 'mentor' => true],
            ['id' => 6, 'name' => '伊藤五郎', 'department' => 'セキュリティ部', 'position' => 'セキュリティエンジニア', 'skills' => ['Python', 'AWS', 'Docker'], 'experience' => 7, 'projects' => 18, 'mentor' => true]
        ]);

        // フィルタリング処理
        if ($request->filled('department')) {
            $members = $members->where('department', $request->department);
        }
        
        if ($request->filled('skill')) {
            $skill = $request->skill;
            $members = $members->filter(function ($member) use ($skill) {
                return in_array($skill, $member['skills']);
            });
        }
        
        if ($request->filled('mentor') && $request->mentor === '1') {
            $members = $members->where('mentor', true);
        }

        if ($request->filled('search')) {
            $search = strtolower($request->search);
            $members = $members->filter(function ($member) use ($search) {
                return str_contains(strtolower($member['name']), $search) || 
                       str_contains(strtolower($member['position']), $search);
            });
        }

        $departments = ['開発部', 'デザイン部', 'データ部', 'インフラ部', 'セキュリティ部'];
        $availableSkills = ['React', 'Laravel', 'Python', 'AWS', 'Docker', 'Vue.js', 'MySQL', 'TypeScript', 'Node.js', 'Figma'];

        return view('search.members', compact('members', 'departments', 'availableSkills'));
    }
}

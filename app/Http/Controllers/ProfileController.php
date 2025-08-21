<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show($id = null)
    {
        // モックユーザーデータ
        $user = [
            'id' => $id ?? 1,
            'name' => '山田太郎',
            'first_name' => '太郎',
            'last_name' => '山田',
            'email' => 'yamada.taro@company.com',
            'department' => '開発部',
            'position' => 'シニアエンジニア',
            'bio' => '5年間のソフトウェア開発経験を持つフルスタックエンジニア。特にReactとNode.jsを使ったWebアプリケーション開発に強みを持っています。新しい技術の学習に積極的で、チームでの知識共有を重視しています。',
            'hire_date' => '2019-04-01',
            'status' => 'active',
            'avatar' => null,
            'experience_years' => 5,
            'projects_count' => 12,
            'mentor_sessions' => 8
        ];

        $skills = collect([
            ['name' => 'React', 'category' => 'フロントエンド', 'proficiency_level' => 'advanced', 'years_of_experience' => 3, 'willing_to_mentor' => true, 'seeking_mentorship' => false],
            ['name' => 'Node.js', 'category' => 'バックエンド', 'proficiency_level' => 'advanced', 'years_of_experience' => 4, 'willing_to_mentor' => true, 'seeking_mentorship' => false],
            ['name' => 'AWS', 'category' => 'インフラ', 'proficiency_level' => 'intermediate', 'years_of_experience' => 2, 'willing_to_mentor' => false, 'seeking_mentorship' => true],
            ['name' => 'TypeScript', 'category' => 'フロントエンド', 'proficiency_level' => 'expert', 'years_of_experience' => 3, 'willing_to_mentor' => true, 'seeking_mentorship' => false],
            ['name' => 'Docker', 'category' => 'インフラ', 'proficiency_level' => 'intermediate', 'years_of_experience' => 2, 'willing_to_mentor' => false, 'seeking_mentorship' => true],
            ['name' => 'MySQL', 'category' => 'データベース', 'proficiency_level' => 'intermediate', 'years_of_experience' => 4, 'willing_to_mentor' => true, 'seeking_mentorship' => false]
        ]);

        $projects = collect([
            ['name' => 'ECサイトリニューアル', 'status' => 'active', 'role' => 'フロントエンドリード', 'start_date' => '2025-01-15', 'skills_used' => ['React', 'TypeScript']],
            ['name' => 'データ分析基盤構築', 'status' => 'completed', 'role' => 'バックエンドエンジニア', 'start_date' => '2024-08-01', 'skills_used' => ['Node.js', 'AWS']],
            ['name' => 'モバイルアプリ開発', 'status' => 'planning', 'role' => 'アーキテクト', 'start_date' => '2025-03-01', 'skills_used' => ['React', 'Node.js']]
        ]);

        $mentorRelations = collect([
            ['type' => 'mentor', 'name' => '田中花子', 'skill' => 'React', 'status' => 'active'],
            ['type' => 'mentor', 'name' => '佐藤次郎', 'skill' => 'TypeScript', 'status' => 'active'],
            ['type' => 'mentee', 'name' => '高橋四郎', 'skill' => 'AWS', 'status' => 'active']
        ]);

        return view('profile.show', compact('user', 'skills', 'projects', 'mentorRelations'));
    }

    public function edit()
    {
        $user = [
            'id' => 1,
            'name' => '山田太郎',
            'first_name' => '太郎',
            'last_name' => '山田',
            'email' => 'yamada.taro@company.com',
            'department' => '開発部',
            'position' => 'シニアエンジニア',
            'bio' => '5年間のソフトウェア開発経験を持つフルスタックエンジニア。特にReactとNode.jsを使ったWebアプリケーション開発に強みを持っています。新しい技術の学習に積極的で、チームでの知識共有を重視しています。',
            'hire_date' => '2019-04-01',
        ];

        $availableSkills = ['React', 'Vue.js', 'Angular', 'Node.js', 'Laravel', 'Python', 'AWS', 'Docker', 'MySQL', 'PostgreSQL', 'TypeScript', 'JavaScript', 'PHP', 'Java', 'Figma'];
        $departments = ['開発部', 'デザイン部', 'データ部', 'インフラ部', 'セキュリティ部', '営業部', '企画部'];

        return view('profile.edit', compact('user', 'availableSkills', 'departments'));
    }
}

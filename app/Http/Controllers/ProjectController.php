<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $projects = collect([
            [
                'id' => 1,
                'name' => 'ECサイトリニューアル',
                'description' => '既存ECサイトの全面リニューアル。ユーザビリティの向上とモバイル対応を重視',
                'status' => 'active',
                'priority' => 'high',
                'start_date' => '2025-01-15',
                'end_date' => '2025-04-30',
                'progress' => 65,
                'owner' => ['name' => '田中花子', 'department' => 'デザイン部'],
                'team_size' => 5,
                'required_skills' => ['React', 'Laravel', 'MySQL', 'Figma', 'AWS'],
                'budget' => 15000000,
                'department' => 'デザイン部'
            ],
            [
                'id' => 2,
                'name' => 'データ分析基盤構築',
                'description' => 'ビッグデータ処理のための分析基盤とダッシュボードの構築',
                'status' => 'planning',
                'priority' => 'medium',
                'start_date' => '2025-02-01',
                'end_date' => '2025-07-31',
                'progress' => 15,
                'owner' => ['name' => '佐藤次郎', 'department' => 'データ部'],
                'team_size' => 4,
                'required_skills' => ['Python', 'AWS', 'Docker', 'Tableau', 'MySQL'],
                'budget' => 12000000,
                'department' => 'データ部'
            ],
            [
                'id' => 3,
                'name' => 'モバイルアプリ開発',
                'description' => 'iOS/Android対応のネイティブアプリ開発',
                'status' => 'active',
                'priority' => 'high',
                'start_date' => '2025-01-20',
                'end_date' => '2025-06-15',
                'progress' => 40,
                'owner' => ['name' => '鈴木三郎', 'department' => '開発部'],
                'team_size' => 6,
                'required_skills' => ['React Native', 'Flutter', 'Firebase', 'Swift', 'Kotlin'],
                'budget' => 20000000,
                'department' => '開発部'
            ],
            [
                'id' => 4,
                'name' => 'API基盤刷新',
                'description' => 'マイクロサービス化に向けたAPI基盤の全面見直し',
                'status' => 'completed',
                'priority' => 'medium',
                'start_date' => '2024-08-01',
                'end_date' => '2024-12-20',
                'progress' => 100,
                'owner' => ['name' => '高橋四郎', 'department' => 'インフラ部'],
                'team_size' => 3,
                'required_skills' => ['Node.js', 'Docker', 'Kubernetes', 'AWS', 'GraphQL'],
                'budget' => 8000000,
                'department' => 'インフラ部'
            ],
            [
                'id' => 5,
                'name' => 'セキュリティ強化プロジェクト',
                'description' => '全社的なセキュリティ監査と脆弱性対策の実施',
                'status' => 'on_hold',
                'priority' => 'critical',
                'start_date' => '2025-03-01',
                'end_date' => '2025-08-31',
                'progress' => 5,
                'owner' => ['name' => '伊藤五郎', 'department' => 'セキュリティ部'],
                'team_size' => 4,
                'required_skills' => ['Security', 'Python', 'Linux', 'AWS', 'Docker'],
                'budget' => 10000000,
                'department' => 'セキュリティ部'
            ]
        ]);

        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}

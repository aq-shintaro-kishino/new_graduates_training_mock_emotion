<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Skill;

class SkillController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $skills = collect([
            ['id' => 1, 'name' => 'React', 'category' => 'フロントエンド', 'description' => 'JavaScriptライブラリ', 'users_count' => 45],
            ['id' => 2, 'name' => 'Laravel', 'category' => 'バックエンド', 'description' => 'PHPフレームワーク', 'users_count' => 38],
            ['id' => 3, 'name' => 'AWS', 'category' => 'インフラ', 'description' => 'クラウドサービス', 'users_count' => 32],
            ['id' => 4, 'name' => 'Python', 'category' => 'バックエンド', 'description' => 'プログラミング言語', 'users_count' => 41],
            ['id' => 5, 'name' => 'Docker', 'category' => 'インフラ', 'description' => 'コンテナ技術', 'users_count' => 29],
            ['id' => 6, 'name' => 'Vue.js', 'category' => 'フロントエンド', 'description' => 'JavaScriptフレームワーク', 'users_count' => 35],
            ['id' => 7, 'name' => 'MySQL', 'category' => 'データベース', 'description' => 'リレーショナルデータベース', 'users_count' => 42],
            ['id' => 8, 'name' => 'Figma', 'category' => 'デザイン', 'description' => 'UIデザインツール', 'users_count' => 18],
        ]);
        
        return view('skills.index', compact('skills'));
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

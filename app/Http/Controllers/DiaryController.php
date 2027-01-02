<?php

namespace App\Http\Controllers;

use App\Http\Requests\DiaryRequest;
use App\Models\Diary;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DiaryController extends Controller
{
    /**
     * 日記一覧画面を表示
     */
    public function index(Request $request): View
    {
        $diaries = $request->user()->diaries()
            ->latest()
            ->latest('id')
            ->paginate(5);

        return view('diaries.index', ['diaries' => $diaries]);
    }

    /**
     * 日記投稿画面を表示
     */
    public function create(): View
    {
        return view('diaries.create');
    }

    /**
     * 投稿処理
     */
    public function store(DiaryRequest $request): RedirectResponse
    {
        $request->user()->diaries()->create($request->validated());

        return redirect()->route('diaries.index');
    }

    /**
     * 日記編集画面を表示
     */
    public function edit(Diary $diary): View
    {
        return view('diaries.edit', ['diary' => $diary]);
    }

    /**
     * 更新処理
     */
    public function update(DiaryRequest $request, Diary $diary): RedirectResponse
    {
        $diary->update($request->validated());

        return redirect()->route('diaries.index');
    }
}

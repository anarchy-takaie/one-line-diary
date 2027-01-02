<?php

namespace App\Http\Controllers;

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
}

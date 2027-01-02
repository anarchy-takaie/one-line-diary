<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    /**
     * ユーザー登録画面表示
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * ユーザー登録処理
     */
    public function store(RegisterRequest $request): RedirectResponse
    {
        $user = User::create($request->validated());

        // 登録後はそのままログイン状態にする
        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/diaries');
    }
}

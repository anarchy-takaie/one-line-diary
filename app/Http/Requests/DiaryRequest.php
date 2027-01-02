<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DiaryRequest extends FormRequest
{
    /**
     * 日記を保存する権限があるか判定
     */
    public function authorize(): bool
    {
        //  ログイン済みかはauthで確認しているため常に許可する
        return true;
    }

    /**
     * バリデーションルール
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'body' => ['required', 'string', 'max:140'],
        ];
    }

    /**
     * エラーメッセージ
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'body.required' => '日記を入力してください。',
            'body.max' => '日記は:max文字以内で入力してください。',
        ];
    }
}

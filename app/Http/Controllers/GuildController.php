<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class GuildController extends Controller
{
    public function showForm()
    {
        return view('guild-form');
    }

    public function register(Request $request)
    {
        //  правила 
        $rules = [
            'name' => 'required|min:2',
            'email' => 'required|email',
            'age' => 'required|integer|min:18',
            'role' => 'required',
            'interests' => 'required|array|min:1',
            'password' => 'required|min:8',
            'password_confirmation' => 'required|same:password',
            'agree' => 'required|accepted'
        ];

        //  сообщения
        $messages = [
            'name.required' => ' Имя охотника обязательно!',
            'name.min' => ' Имя должно быть не короче 2 символов!',
            'email.email' => ' Это не похоже на охотническую почту!',
            'age.min' => ' Мы принимаем охотников только от 18 лет!',
            'interests.required' => ' Выбери хотя бы одно направление!',
            'password.min' => ' Пароль должен быть не менее 8 символов!',
            'password_confirmation.same' => ' Пароли не совпадают!',
            'agree.accepted' => ' Ты должен принять правила охотников за привидениями!'
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect('/')
                ->withErrors($validator)
                ->withInput();
        }

        // Успех! Авантюрист принят в гильдию
        $adventurer = $request->only(['name', 'email', 'age', 'role', 'interests', 'comment']);
        
        return view('success', compact('adventurer'));
    }
}
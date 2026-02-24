<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Отображение страницы профиля
    public function edit()
    {
        $user = auth()->user();
        return view('profile', compact('user'));
    }

    // Сохранение изменений
    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name'  => ['required', 'string', 'max:255'],
            // Логин и Email должны быть уникальны, исключая текущего пользователя
            'login' => ['required', 'string', 'max:255', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            // Пароль необязателен (nullable), но если введен — должен быть подтвержден
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $user->name  = $request->name;
        $user->login = $request->login;
        $user->email = $request->email;

        // Если поле пароля заполнено, хешируем и обновляем
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'Данные профиля успешно обновлены!');
    }
}
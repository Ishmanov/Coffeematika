<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationCodeMail;

class RegisterController extends Controller
{
    public function showRegistrationForm() {
        return view('auth.register');
    }

    public function sendVerificationCode(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = $request->email;

        // Если email уже зарегистрирован — сообщаем об этом
        if (User::where('email', $email)->exists()) {
            return response()->json(['message' => 'Данный email уже зарегистрирован.'], 422);
        }

        $code = random_int(100000, 999999);
        // Сохраняем код в кэше на 15 минут
        Cache::put('verify:'.$email, $code, now()->addMinutes(15));

        try {
            Mail::to($email)->send(new VerificationCodeMail($code));
        } catch (\Exception $e) {
            return response()->json(['message' => 'Ошибка отправки письма.'], 500);
        }

        return response()->json(['message' => 'Код отправлен на ваш email.']);
    }

    public function register(Request $request) {
        $request->validate([
            'login' => ['required', 'string', 'max:255', 'unique:users'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users', 'regex:/@/'],
            'verification_code' => ['required'],
            'password' => ['required', 'confirmed', 'min:8'],
            'rules' => ['accepted'],
        ], [
            'login.required' => 'Логин обязательно.',
            'login.unique' => 'Данный логин занят.',
            'email.unique' => 'Данный email занят.',
            'email.regex' => 'Email должен содержать символ @.',
            'verification_code.required' => 'Введите код подтверждения, отправленный на email.',
            'password.confirmed' => 'Пароли не совпадают.',
            'password.min' => 'Пароль должен быть не менее 8 символов.',
            'rules.accepted' => 'Вы должны принять правила регистрации.',
        ]);

        // Проверяем код подтверждения
        $cached = Cache::get('verify:'.$request->email);
        if(!$cached || $cached != $request->verification_code) {
            return back()->withErrors(['verification_code' => 'Неверный код подтверждения.'])->withInput();
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'login' => $request->login,
            'password' => $request->password,
        ]);

        // Удаляем одноразовый код
        Cache::forget('verify:'.$request->email);

        Auth::login($user);

        return redirect()->route('catalog.index');
    }
}

<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Illuminate\Support\Str;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    //パスワードが7文字だとエラーが出ることのテスト
    public function register_requires_minimum_password_length()
    {
        $data = [
            'name' => 'test name',
            'email' => 'user_'.Str::random(8).'@example.com',
            'password' => 'passwor',               // 7文字（バリデーション失敗）
            'password_confirmation' => 'passwor',
        ];

        $response = $this->post(route('register'), $data);

        // 期待：password キーにエラーがあること
        $response->assertSessionHasErrors(['password']);
        $response->assertStatus(302);
    }

    //名前が51字以上だとエラーが出ることのテスト
    public function test_register_name_exceeds_max_length_and_fails()
    {
        $data = [
            'name' => str_repeat('a', 51),
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ];
    $response = $this->post('/register', $data);
    $response->assertSessionHasErrors(['name']);
    }

    //名前が50文字で登録が成功することのテスト
public function test_register_name_at_max_length_no_error()
    {	 
        $data = [
            'name' => str_repeat('a', 50),
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',];
    $response = $this->post('/register', $data);
    $response->assertSessionDoesntHaveErrors(['name']);
    }
}
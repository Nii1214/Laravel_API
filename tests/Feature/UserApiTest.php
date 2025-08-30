<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;

class UserApiTest extends TestCase
{
    // テスト後にデータベースをリフレッシュ
    use RefreshDatabase, WithFaker;

    /**
     * ユーザーがAPIから取得できることを確認
     * php artisan test tests/Feature/UserApiTest.php
     */
    public function testUsersIndex(): void
    {
        // テスト用ユーザーを作成
        $user = User::factory()->create(['role' => 'admin']);

        // 認証済みとしてエンドポイントにリクエスト送信
        $response = $this->actingAs($user)->get('/api/admin/users');

        // ステータスコード：200かを確認する
        $response->assertStatus(200);

        // JSONレスポンスの構造が正しいか確認
        $response->assertJson([
            'data' => [
                [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'user_status' => $user->user_status,
                    'role' => $user->role
                ]
            ]
        ]);
    }
}

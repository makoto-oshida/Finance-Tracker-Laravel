<?php

namespace Tests\Feature;

use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use GuzzleHttp\Promise\Create;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    // ログインページが表示される
    public function test_login_page_can_be_displayed()
    {
        $response = $this->get(route('login'));

        $response->assertStatus(200);
    }

    // 登録済みユーザーはログインできる

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create();

        $response = $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('transactions.index'));
    }

    // 未ログインでは一覧を見られない
    public function test_unauthenticated_user_cannot_see_transaction_list(): void
    {
        $response = $this->get(route('transactions.index'));

        $response->assertRedirect(route('login'));
    }

    // ログインすると一覧を見られる
    public function test_authenticated_user_can_see_transaction_list(): void
    {
        $user = User::factory()->create();
        $date = now()->format('Y-m-d');
        $this->actingAs($user);
        Transaction::create([
            'user_id' => $user->id,
            'date' => $date,
            'category' => '給与',
            'type' => 'income',
            'amount' => 200000,
        ]);
        Transaction::create([
            'user_id' => $user->id,
            'date' => $date,
            'category' => '車両',
            'type' => 'expense',
            'amount' => 30000,
        ]);

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee($date);
        $response->assertSee('給与');
        $response->assertSee('車両');
        $response->assertSee('200000');
        $response->assertSee('30000');
    }
    // 取引登録画面が表示される
    public function test_authenticated_user_can_see_create_transaction_form(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $response = $this->get(route('transactions.create'));

        $response->assertStatus(200);
    }

    // 取引を登録できる
    public function test_authenticated_user_can_create_transaction(): void
    {
        $date = now()->format('Y-m-d');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('transactions.store'), [
            'user_id' => $user->id,
            'date' => $date,
            'category' => 'test',
            'type' => 'income',
            'amount' => 200000,
        ]);

        $response->assertRedirect(route('transactions.index'));
        $this->assertDatabaseHas('transactions', ['category' => 'test']);
    }
    // 取引編集画面が表示される
    public function test_authenticated_user_can_see_transaction_edit_form(): void
    {
        $user = User::factory()->create();
        $transaction = Transaction::factory()->create(['user_id' => $user->id]);
        $this->actingAs($user);

        $response = $this->get(route('transactions.edit', $transaction));

        $response->assertStatus(200);
    }
    // 取引を更新できる
    public function test_authenticated_user_can_update_transaction(): void
    {
        $date = now()->format('Y-m-d');
        $user = User::factory()->create();
        $transaction = Transaction::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->put(route('transactions.update', $transaction), [
            'user_id' => $user->id,
            'date' => $date,
            'category' => 'afterEdit',
            'type' => 'income',
            'amount' => 200000,
        ]);

        $response->assertRedirect(route('transactions.index'));
        $this->assertDatabaseHas('transactions', ['category' => 'afterEdit']);
    }
    // 他人の取引編集画面は表示できない
    public function test_authenticated_user_cannot_access_other_users_transaction_edit_form(): void
    {
        $user = User::factory()->create();
        $userOther = User::factory()->create();
        $transactionOther = Transaction::factory()->create(['user_id' => $userOther->id]);
        $this->actingAs($user);

        $response = $this->get(route('transactions.edit', [$transactionOther]));

        $response->assertStatus(403);
    }
    // 他人の取引を更新できない
    public function test_authenticated_user_cannot_update_other_users_transaction(): void
    {
        $date = now()->format('Y-m-d');
        $user = User::factory()->create();
        $userOther = User::factory()->create();
        $transactionOther = Transaction::factory()->create([
            'user_id' => $userOther->id,
            'date' => $date,
            'category' => 'beforeEdit',
            'type' => 'income',
            'amount' => 200000,]);
        
        $response = $this->actingAs($user)->put(route('transactions.update',$transactionOther),[
            'user_id' => $user->id,
            'date' => $date,
            'category' => 'afterEdit',
            'type' => 'income',
            'amount' => 200000,
        ]);

        $response->assertForbidden();

        $this->assertDatabaseHas('transactions', [
            'user_id' => $userOther->id,
            'date' => $date,
            'category' => 'beforeEdit',
            'type' => 'income',
            'amount' => 200000,]);
    }

    // 取引を削除できる
    public function test_authenticated_user_can_delete_transaction(): void
    {
        $user = User::factory()->create();
        $transaction = Transaction::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user)->delete(route('transactions.destroy', $transaction));

        $response->assertRedirect(route('transactions.index'));
        $this->assertDatabaseMissing('transactions', ['id' => $transaction->id]);
    }
    // 他人の取引は削除できない
    public function test_authenticated_user_cannot_delete_other_users_transaction(): void
    {
        $user = User::factory()->create();
        $userOther = User::factory()->create();
        $transactionOther = Transaction::factory()->create(['user_id' => $userOther->id]);
        $this->actingAs($user);

        $response = $this->delete(route('transactions.destroy', [$transactionOther]));

        $response->assertStatus(403);
    }
}

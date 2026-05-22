<?php

namespace Tests\Feature;

use App\Models\Transaction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_returns_a_successful_response(): void
    {
        Transaction::create(
            [
                'date' => '2026-5-23',
                'category' => '給与',
                'type' => 'income',
                'amount' => 200000,
            ],
            [
                'date' => '2026-5-23',
                'category' => '車両',
                'type' => 'expense',
                'amount' => 30000,

            ]
        );
        $response = $this->get('/');

        $response->assertStatus(200);
    }
}

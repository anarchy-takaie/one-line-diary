<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiaryTest extends TestCase
{
    use RefreshDatabase;

    public function test_他人の日記は編集できない(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $diary = $owner->diaries()->create(['body' => '元の日記']);

        $this->actingAs($other)->get("/diaries/{$diary->id}/edit")->assertForbidden();
        $this->actingAs($other)->put("/diaries/{$diary->id}", ['body' => '書き換え'])->assertForbidden();

        $this->assertSame('元の日記', $diary->fresh()->body);
    }
}

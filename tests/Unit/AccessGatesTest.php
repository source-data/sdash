<?php

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use App\User;
use App\Models\Comment;
use App\Models\Panel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AccessGatesTest extends TestCase
{
    use RefreshDatabase;

    protected $owner;
    protected $otherUser;
    protected $panel;

    public function setUp(): void
    {
        parent::setUp();
        $this->owner = User::factory()->create(['role' => User::USER_ROLE_USER]);
        $this->otherUser = User::factory()->create(['role' => User::USER_ROLE_USER]);
        // a private panel the owner is neither an author of nor shares via a group
        $this->panel = Panel::factory()->create(['user_id' => $this->owner->id, 'is_public' => false]);

        // being an author of some other panel must not grant access to this one
        $otherPanel = Panel::factory()->create(['user_id' => $this->otherUser->id, 'is_public' => false]);
        $otherPanel->authors()->attach($this->otherUser->id, ['role' => User::PANEL_ROLE_CORRESPONDING_AUTHOR, 'order' => 0]);
    }

    #[Test]
    public function the_panel_owner_can_access_and_modify_their_panel()
    {
        $gate = Gate::forUser($this->owner);
        $this->assertTrue($gate->allows('access-panel', $this->panel));
        $this->assertTrue($gate->allows('view-panel', $this->panel));
        $this->assertTrue($gate->allows('modify-panel', $this->panel));
        $this->assertTrue($gate->allows('modify-panel-tags', $this->panel));
    }

    #[Test]
    public function other_users_cannot_access_or_modify_a_private_panel()
    {
        $gate = Gate::forUser($this->otherUser);
        $this->assertFalse($gate->allows('access-panel', $this->panel));
        $this->assertFalse($gate->allows('view-panel', $this->panel));
        $this->assertFalse($gate->allows('modify-panel', $this->panel));
        $this->assertFalse($gate->allows('modify-panel-tags', $this->panel));
    }

    #[Test]
    public function only_the_comment_author_can_modify_a_comment()
    {
        $comment = Comment::factory()->create(['user_id' => $this->owner->id, 'panel_id' => $this->panel->id]);

        $this->assertTrue(Gate::forUser($this->owner)->allows('modify-comment', $comment));
        $this->assertFalse(Gate::forUser($this->otherUser)->allows('modify-comment', $comment));
    }
}

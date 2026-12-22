<?php

namespace Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use App\User;
use App\Models\Panel;
use App\Models\Group;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class UserTest extends TestCase
{

    use RefreshDatabase;

    #[Test]
    public function a_user_can_be_created_and_stored_in_database()
    {
        $user = User::factory()->create();

        $dbUser = User::first();

        $this->assertEquals($user->id, $dbUser->id);
        $this->assertEquals($user->email, $dbUser->email);
        $this->assertEquals($user->role, $dbUser->role);
    }

    #[Test]
    public function the_user_model_can_identify_whether_it_is_an_admin()
    {
        $adminUser = User::factory()->create(['role' => 'admin']);
        $superUser = User::factory()->create(['role' => 'superadmin']);
        $normalUser = User::factory()->create(['role' => 'user']);

        $this->assertTrue($adminUser->is_admin());
        $this->assertTrue($superUser->is_superadmin());
        $this->assertFalse($normalUser->is_superadmin());
        $this->assertFalse($normalUser->is_admin());
    }

    #[Test]
    public function a_user_can_own_panels()
    {
        $user = User::factory()->create();
        $panel1 = Panel::factory()->create(['user_id' => $user->id]);

        $userPanels = User::find($user->id)->panels;
        $this->assertEquals(count($userPanels), 1, "There should be one panel");
        $this->assertEquals($userPanels[0]->id, $panel1->id);

        $panel2 = Panel::factory()->create(['user_id' => $user->id]);

        $userPanels2 = User::find($user->id)->panels;
        $this->assertEquals(count($userPanels2), 2, "There should be two panels");
    }

    #[Test]
    public function a_user_can_join_a_group_as_a_pending_member()
    {
        $user = User::factory()->create();
        $owner = User::factory()->create(['id' => 99]);
        $group = Group::factory()->create();
        $owner->groups()->attach($group->id, ['status' => 'confirmed', 'role' => 'admin']);
        $user->groups()->attach($group->id, ['status' => 'pending']);

        $dbUser = User::find($user->id);

        $groups = $dbUser->groups()->withPivot('status')->get();
        $this->assertEquals(count($groups), 1);
        $this->assertEquals($group->id, $groups[0]->id);
        $this->assertEquals('pending', $groups[0]->pivot->status);

        $pendingGroups = $dbUser->pendingGroups;
        $this->assertEquals(count($pendingGroups), 1);
        $this->assertEquals($pendingGroups[0]->id, $group->id);
    }

    #[Test]
    public function a_user_can_join_a_group_as_a_confirmed_user()
    {
        $user = User::factory()->create();
        $owner = User::factory()->create(['id' => 99]);
        $group = Group::factory()->create();
        $owner->groups()->attach($group->id, ['status' => 'confirmed', 'role' => 'admin']);
        $user->groups()->attach($group->id, ['status' => 'confirmed']);

        $dbUser = User::find($user->id);

        $groups = $dbUser->groups()->withPivot('status')->get();
        $this->assertEquals(count($groups), 1);
        $this->assertEquals($group->id, $groups[0]->id);
        $this->assertEquals('confirmed', $groups[0]->pivot->status);

        $confirmedGroups = $dbUser->confirmedGroups;
        $this->assertEquals(count($confirmedGroups), 1);
        $this->assertEquals($confirmedGroups[0]->id, $group->id);
    }
}

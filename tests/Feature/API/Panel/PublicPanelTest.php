<?php

namespace Tests\Feature\API\Panel;

use PHPUnit\Framework\Attributes\Test;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use App\Models\Image;
use App\Models\Panel;
use App\User;
use Tests\TestCase;

class PublicPanelTest extends TestCase
{

    use RefreshDatabase;
    protected $user;
    protected $privatePanel;
    protected $publicPanel;

    public function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(); //randomly generated user will have id = 0
        $this->privatePanel = Panel::factory()->create(['user_id' => $this->user->id, 'is_public' => false]);
        $this->publicPanel = Panel::factory()->create(['user_id' => $this->user->id, 'is_public' => true]);
    }

    #[Test]
    public function the_public_panel_list_only_contains_public_panels()
    {
        $response = $this->getJson('api/public/panels');

        $response->assertStatus(200);

        //the DATA array will have one item
        $response->assertJsonCount(1, 'DATA.data');

        //the one item will have the public panel id
        $response->assertJsonPath('DATA.data.0.id', $this->publicPanel->id);
    }

    #[Test]
    public function an_unauthenticated_user_can_view_public_panel_details()
    {
        $response = $this->getJson("api/public/panels/{$this->publicPanel->id}");

        $response->assertStatus(200);

        //the response will contain the correct id
        $response->assertJsonPath('DATA.0.id', $this->publicPanel->id);
    }

    #[Test]
    public function an_unauthenticated_user_cannot_view_private_panel_details()
    {
        $response = $this->getJson("api/public/panels/{$this->privatePanel->id}");

        $response->assertStatus(401);
    }

    #[Test]
    public function an_unauthenticated_user_can_view_a_public_panel_image()
    {
        $this->storeImage($this->publicPanel);

        foreach (['api/public', 'public-api'] as $prefix) {
            $this->get("{$prefix}/panels/{$this->publicPanel->id}/image")->assertStatus(200);
        }
    }

    #[Test]
    public function an_unauthenticated_user_cannot_view_a_private_panel_image()
    {
        $this->storeImage($this->privatePanel);

        foreach (['api/public', 'public-api'] as $prefix) {
            $this->get("{$prefix}/panels/{$this->privatePanel->id}/image")->assertStatus(401);
        }
    }

    protected function storeImage(Panel $panel): void
    {
        $image = Image::factory()->create(['panel_id' => $panel->id]);
        $dir = config('filesystems.disks.panels.root') . DIRECTORY_SEPARATOR . $panel->id;
        if (!is_dir($dir)) mkdir($dir, 0755, true);
        file_put_contents($dir . DIRECTORY_SEPARATOR . $image->preview_filename, 'not really a jpeg');
        $this->beforeApplicationDestroyed(function () use ($dir, $image) {
            @unlink($dir . DIRECTORY_SEPARATOR . $image->preview_filename);
            @rmdir($dir);
        });
    }
}

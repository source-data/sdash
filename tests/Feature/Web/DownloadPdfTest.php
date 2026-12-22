<?php

namespace Tests\Feature\Web;

use PHPUnit\Framework\Attributes\Test;
use App\User;
use App\Models\Image;
use App\Models\Panel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DownloadPdfTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function a_public_panel_can_be_downloaded_as_pdf()
    {
        $user = User::factory()->create();
        $panel = Panel::factory()->create(['user_id' => $user->id, 'is_public' => true, 'title' => 'PDF title', 'caption' => 'PDF caption']);
        $image = Image::factory()->create(['panel_id' => $panel->id]);

        // a real JPEG preview, as the upload pipeline writes it
        $path = Storage::disk()->path($panel->save_path) . $image->preview_filename;
        if (!is_dir(dirname($path))) mkdir(dirname($path), 0755, true);
        $gd = imagecreatetruecolor(400, 300);
        imagejpeg($gd, $path);
        $this->beforeApplicationDestroyed(function () use ($path) {
            @unlink($path);
            @rmdir(dirname($path));
        });

        // TCPDF writes the PDF straight to the output buffer ('D' mode), not into the response
        ob_start();
        $response = $this->get("/panels/{$panel->id}/pdf");
        $pdf = ob_get_clean();

        $response->assertStatus(200);
        $this->assertStringStartsWith('%PDF-', $pdf);
        $this->assertStringContainsString('%%EOF', $pdf);
    }
}

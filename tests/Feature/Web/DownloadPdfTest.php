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

        // a real JPEG preview where the upload pipeline writes it; the disk joins the path
        ob_start();
        imagejpeg(imagecreatetruecolor(400, 300));
        Storage::disk()->put($panel->save_path . $image->preview_filename, ob_get_clean());
        $this->beforeApplicationDestroyed(fn () => Storage::disk()->deleteDirectory($panel->save_path));

        // TCPDF only reads files from allowed paths, which include the working directory and the
        // script's directory: run from public/index.php as PHP-FPM does, not from the repo root
        $cwd = getcwd();
        $script = $_SERVER['SCRIPT_FILENAME'];
        chdir(public_path());
        $_SERVER['SCRIPT_FILENAME'] = public_path('index.php');

        // TCPDF writes the PDF straight to the output buffer ('D' mode), not into the response
        ob_start();
        try {
            $response = $this->get("/panels/{$panel->id}/pdf");
        } finally {
            $pdf = ob_get_clean();
            chdir($cwd);
            $_SERVER['SCRIPT_FILENAME'] = $script;
        }

        $response->assertStatus(200);
        $this->assertStringStartsWith('%PDF-', $pdf);
        $this->assertStringContainsString('%%EOF', $pdf);
    }
}

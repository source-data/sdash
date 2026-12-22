<?php

namespace Tests\Feature\Web;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use App\User;
use App\Models\File;
use App\Models\Image;
use App\Models\Panel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use ZipArchive;

class DownloadArchiveTest extends TestCase
{
    use RefreshDatabase;

    public static function archives(): array
    {
        // route, archive file name, entry for the image, entry for the attachment
        return [
            'zip' => ['zip', 'Archive_title.zip', 'files/image.jpg', 'files/data.csv'],
            'dar' => ['dar', 'Archive_title.smartfigure', 'image.jpg', 'data.csv'],
        ];
    }

    #[Test]
    #[DataProvider('archives')]
    public function a_public_panel_can_be_downloaded_with_its_image_and_files(string $route, string $archive, string $imageEntry, string $fileEntry)
    {
        $user = User::factory()->create();
        $panel = Panel::factory()->create(['user_id' => $user->id, 'is_public' => true, 'title' => 'Archive title']);
        $image = Image::factory()->create(['panel_id' => $panel->id, 'original_filename' => 'image.jpg']);
        $file = File::create([
            'panel_id' => $panel->id,
            'type' => 'file',
            'original_filename' => 'data.csv',
            'filename' => 'stored-data.csv',
            'mime_type' => 'text/csv',
            'file_size' => 5,
        ]);

        // fixtures where the upload pipeline writes them; the disk joins the paths
        $disk = Storage::disk();
        $disk->put($panel->save_path . $image->preview_filename, 'image');
        $disk->put($panel->save_path . 'attachments/' . $file->filename, 'a,b,c');
        $this->beforeApplicationDestroyed(fn () => Storage::disk()->deleteDirectory($panel->save_path));

        // the archive is written into the panel's directory before it is streamed
        $this->get("/panels/{$panel->id}/{$route}")->assertStatus(200);

        $this->assertTrue($disk->exists($panel->save_path . $archive));
        $zip = new ZipArchive();
        $this->assertTrue($zip->open($disk->path($panel->save_path . $archive)));
        $this->assertSame('image', $zip->getFromName($imageEntry));
        $this->assertSame('a,b,c', $zip->getFromName($fileEntry));
        $zip->close();
    }
}

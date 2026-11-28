<?php

namespace Tests\Feature\Site;

use App\Models\Media;
use App\Support\ImageVariants;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\ComponentAttributeBag;
use Tests\TestCase;

class ImageVariantsTest extends TestCase
{
    use RefreshDatabase;

    private function jpeg(int $w, int $h): Media
    {
        Storage::fake('public');
        $img = imagecreatetruecolor($w, $h);
        imagefill($img, 0, 0, imagecolorallocate($img, 20, 120, 160));
        $path = 'media/test/photo.jpg';
        Storage::disk('public')->makeDirectory('media/test');
        imagejpeg($img, Storage::disk('public')->path($path));

        return Media::create(['path' => $path, 'credit' => 'c', 'alt' => 'a']);
    }

    public function test_builds_webp_variants_without_upscaling(): void
    {
        $m = $this->jpeg(1000, 600);
        ImageVariants::generate($m);
        $m->refresh();

        $this->assertSame([400, 800, 1000], array_map('intval', array_keys($m->variants)));
        $this->assertSame(1000, $m->width);
        $this->assertSame(600, $m->height);
        foreach ($m->variants as $path) {
            Storage::disk('public')->assertExists($path);
            $this->assertStringEndsWith('.webp', $path);
        }
        $this->assertStringContainsString('400w', $m->srcset());
    }

    public function test_small_images_get_a_single_variant(): void
    {
        $m = $this->jpeg(300, 200);
        ImageVariants::generate($m);

        $this->assertSame([300], array_map('intval', array_keys($m->fresh()->variants)));
    }

    public function test_img_component_emits_srcset_and_dimensions(): void
    {
        $m = $this->jpeg(1000, 600);
        ImageVariants::generate($m);

        $html = view('components.site.img', ['media' => $m->fresh(), 'sizes' => '100vw', 'eager' => false, 'attributes' => new ComponentAttributeBag])->render();

        $this->assertStringContainsString('srcset=', $html);
        $this->assertStringContainsString('width="1000" height="600"', $html);
        $this->assertStringContainsString('loading="lazy"', $html);
    }

    public function test_images_without_variants_still_render(): void
    {
        $m = Media::create(['path' => 'x.jpg', 'alt' => 'Plain']);
        $html = view('components.site.img', ['media' => $m, 'sizes' => '100vw', 'eager' => false, 'attributes' => new ComponentAttributeBag])->render();

        $this->assertStringNotContainsString('srcset', $html);
        $this->assertStringContainsString('alt="Plain"', $html);
    }
}

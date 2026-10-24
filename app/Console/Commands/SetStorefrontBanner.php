<?php

namespace App\Console\Commands;

use App\Models\File;
use App\Models\Setting;
use Illuminate\Support\Str;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Upload an image into the media library and use it for a storefront banner,
 * the same way the admin "Storefront" settings page does. The previous image
 * stays in the media library, so this can be undone from the admin panel.
 */
class SetStorefrontBanner extends Command
{
    protected $signature = 'storefront:banner
        {image : Path of the image, relative to the project root}
        {--banner=storefront_one_column_banner : Banner setting prefix}
        {--url= : Call to action URL (kept unchanged when omitted)}';

    protected $description = 'Upload an image and use it for a storefront banner';

    public function handle()
    {
        $source = base_path($this->argument('image'));

        if (! is_file($source)) {
            $this->error("Image not found: {$source}");

            return self::FAILURE;
        }

        $prefix = $this->option('banner');
        $extension = strtolower(pathinfo($source, PATHINFO_EXTENSION));
        $path = 'media/' . Str::random(40) . '.' . $extension;

        Storage::disk('public_storage')->put($path, file_get_contents($source));

        $file = File::create([
            'user_id' => optional(\App\Models\User::orderBy('id')->first())->id ?? 1,
            'disk' => 'public_storage',
            'filename' => basename($source),
            'path' => $path,
            'extension' => $extension,
            'mime' => mime_content_type($source),
            'size' => (string) filesize($source),
        ]);

        $previous = setting("{$prefix}_file_id");

        foreach (supported_locale_keys() as $locale) {
            app()->setLocale($locale);
            Setting::setMany(['translatable' => ["{$prefix}_file_id" => $file->id]]);
        }

        if ($this->option('url')) {
            Setting::set("{$prefix}_call_to_action_url", $this->option('url'));
        }

        Cache::tags('settings')->flush();

        $this->info("Banner {$prefix} now uses file #{$file->id} ({$file->path}). Previous file id: " . ($previous ?: 'none'));

        return self::SUCCESS;
    }
}

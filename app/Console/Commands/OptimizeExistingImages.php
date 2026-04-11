<?php

namespace FleetCart\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Intervention\Image\ImageManagerStatic as Image;
class OptimizeExistingImages extends Command
{
    protected $signature = 'images:optimize';
    protected $description = 'Optimize all existing images in media folder';

    public function handle()
    {
        // المسار اللي أنت بعته
        $path = public_path('storage/media');
        
        // هنجيب كل الصور (jpg, jpeg, png)
        $files = File::allFiles($path);
        $count = count($files);

        $this->info("Found {$count} files. Starting optimization...");

        foreach ($files as $file) {
            $extension = strtolower($file->getExtension());
            
            if (in_array($extension, ['jpg', 'jpeg', 'png'])) {
                try {
                    // ضغط الصورة: عرض 1200 بكسل كحد أقصى وجودة 70%
                    $img = Image::make($file->getRealPath());
                    
                    $img->resize(1200, null, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    })->save($file->getRealPath(), 70);

                    $this->line("Optimized: {$file->getFilename()}");
                } catch (\Exception $e) {
                    $this->error("Failed: {$file->getFilename()} - " . $e->getMessage());
                }
            }
        }

        $this->info('Done! All images have been optimized.');
    }
}
<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class MediaService
{
    /**
     * Upload een nieuwe afbeelding en koppel deze aan een model
     */
    public function upload($model, UploadedFile $file, ?string $directory = null): Media
    {
        $disk = 'public';

        // 2. Genereer een veilige, unieke bestandsnaam (Laravel's hashName)
        $filename = $file->hashName();

        // 3. Bouw het relatieve en absolute pad op
        $relativePath = $directory ? $directory.'/'.$filename : $filename;
        $absolutePath = storage_path('app/public/'.$relativePath);

        // 4. Zorg dat de map fysiek bestaat op je WAMP server
        if (! file_exists(dirname($absolutePath))) {
            mkdir(dirname($absolutePath), 0755, true);
        }

        // 5. INTERVENTION MAGIE: Start de manager, lees de foto, verklein en sla op
        $manager = new ImageManager(new Driver);
        $image = $manager->read($file);
        $image->scaleDown(width: 800); // Maximaal 800px breed, verhouding blijft perfect!
        $image->save($absolutePath);

        // 6. Omdat de foto nu veel kleiner is, moeten we de NIEUWE bestandsgrootte berekenen voor de database
        $newSize = filesize($absolutePath);

        // 7. Sla het record op in de database
        $media = new Media([
            'disk' => $disk,
            'directory' => $directory,
            'filename' => $filename,
            'mime_type' => $file->getClientMimeType(),
            'size' => $newSize, // We slaan hier de nieuwe, kleinere grootte op!
        ]);

        $model->media()->save($media);

        return $media;
    }

    /**
     * Vervang een bestaande afbeelding
     */
    public function replace($model, UploadedFile $file, ?string $directory = null): Media
    {
        if ($model->media) {
            $this->deleteFile($model->media);
            $model->media->delete();
        }

        return $this->upload($model, $file, $directory);
    }

    /**
     * Verwijder enkel de fysieke file
     */
    public function deleteFile(Media $media): void
    {
        $path = $media->path();

        if (Storage::disk($media->disk)->exists($path)) {
            Storage::disk($media->disk)->delete($path);
        }
    }

    /**
     * Verwijder file en media record
     */
    public function delete(Media $media): void
    {
        $this->deleteFile($media);

        $media->delete();
    }
}

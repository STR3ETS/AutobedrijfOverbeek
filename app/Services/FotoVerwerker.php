<?php

namespace App\Services;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Verkleint geüploade foto's naar een webformaat en maakt een miniatuur.
 */
class FotoVerwerker
{
    private const GROOT = 1920;
    private const THUMB = 720;
    private const KWALITEIT = 82;

    /** @return array{pad: string, thumb_pad: string} */
    public function opslaan(UploadedFile $bestand, string $map): array
    {
        $bron = $this->lees($bestand);
        $naam = Str::random(24);

        $pad = "{$map}/{$naam}.jpg";
        $thumbPad = "{$map}/{$naam}-thumb.jpg";

        Storage::disk('public')->put($pad, $this->alsJpeg($bron, self::GROOT));
        Storage::disk('public')->put($thumbPad, $this->alsJpeg($bron, self::THUMB));

        return ['pad' => $pad, 'thumb_pad' => $thumbPad];
    }

    private function lees(UploadedFile $bestand): GdImage
    {
        $inhoud = file_get_contents($bestand->getRealPath());
        $afbeelding = $inhoud !== false ? @imagecreatefromstring($inhoud) : false;

        if (! $afbeelding) {
            throw new RuntimeException('Deze foto kon niet gelezen worden. Gebruik JPG, PNG of WebP.');
        }

        return $this->draaiRecht($afbeelding, $bestand);
    }

    /** Telefoonfoto's bevatten vaak alleen een EXIF-kantelmarkering in plaats van gedraaide pixels. */
    private function draaiRecht(GdImage $afbeelding, UploadedFile $bestand): GdImage
    {
        if (! function_exists('exif_read_data') || $bestand->getMimeType() !== 'image/jpeg') {
            return $afbeelding;
        }

        $orientatie = @exif_read_data($bestand->getRealPath())['Orientation'] ?? 1;

        $hoek = match ($orientatie) {
            3 => 180,
            6 => -90,
            8 => 90,
            default => 0,
        };

        return $hoek ? imagerotate($afbeelding, $hoek, 0) : $afbeelding;
    }

    private function alsJpeg(GdImage $bron, int $maximaal): string
    {
        $breedte = imagesx($bron);
        $hoogte = imagesy($bron);
        $schaal = min(1, $maximaal / max($breedte, $hoogte));

        $doel = imagecreatetruecolor(max(1, (int) round($breedte * $schaal)), max(1, (int) round($hoogte * $schaal)));
        // Witte achtergrond voor transparante PNG's
        imagefill($doel, 0, 0, imagecolorallocate($doel, 255, 255, 255));
        imagecopyresampled($doel, $bron, 0, 0, 0, 0, imagesx($doel), imagesy($doel), $breedte, $hoogte);
        imageinterlace($doel, true);

        ob_start();
        imagejpeg($doel, null, self::KWALITEIT);
        $jpeg = ob_get_clean();

        if ($jpeg === false || $jpeg === '') {
            throw new RuntimeException('De foto kon niet verwerkt worden.');
        }

        return $jpeg;
    }
}

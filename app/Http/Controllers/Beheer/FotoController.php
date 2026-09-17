<?php

namespace App\Http\Controllers\Beheer;

use App\Http\Controllers\Controller;
use App\Models\Occasion;
use App\Models\OccasionFoto;
use App\Services\FotoVerwerker;
use Illuminate\Http\Request;
use RuntimeException;

class FotoController extends Controller
{
    public function store(Request $request, FotoVerwerker $verwerker)
    {
        $request->validate([
            'foto'         => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:20480'],
            'occasion_id'  => ['nullable', 'integer', 'exists:occasions,id'],
            'upload_token' => ['required_without:occasion_id', 'nullable', 'uuid'],
        ], [
            'foto.mimes' => 'Alleen JPG, PNG of WebP foto\'s zijn toegestaan.',
            'foto.max'   => 'Deze foto is te groot (maximaal 20 MB).',
        ]);

        $this->ruimVergetenUploadsOp();

        $occasionId = $request->input('occasion_id');
        $map = $occasionId ? "occasions/{$occasionId}" : 'occasions/tijdelijk';

        try {
            $paden = $verwerker->opslaan($request->file('foto'), $map);
        } catch (RuntimeException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        $volgorde = $occasionId
            ? (int) OccasionFoto::where('occasion_id', $occasionId)->max('volgorde') + 1
            : (int) OccasionFoto::where('upload_token', $request->input('upload_token'))->max('volgorde') + 1;

        $foto = OccasionFoto::create($paden + [
            'occasion_id'  => $occasionId,
            'upload_token' => $occasionId ? null : $request->input('upload_token'),
            'volgorde'     => $volgorde,
        ]);

        return response()->json([
            'id'        => $foto->id,
            'url'       => $foto->url(),
            'thumb_url' => $foto->thumbUrl(),
        ], 201);
    }

    public function destroy(OccasionFoto $foto)
    {
        $foto->delete();

        return response()->noContent();
    }

    /** Foto's die wel geüpload zijn maar waarvan de occasion nooit is opgeslagen. */
    private function ruimVergetenUploadsOp(): void
    {
        OccasionFoto::whereNull('occasion_id')
            ->where('created_at', '<', now()->subDay())
            ->get()
            ->each->delete();
    }
}

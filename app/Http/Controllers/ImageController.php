<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Intervention\Image\ImageManager;
use Intervention\Image\Gd\GdDriver;

class ImageController extends Controller
{
    protected $imageManager;

    public function __construct()
    {
        // inisialisasi ImageManager
        $manager = new ImageManager(new GdDriver());
    }

    public function index()
    {
        return view('index');
    }

    public function generate(Request $request)
    {
        $request->validate([
            'reference' => 'nullable|image|max:2048'
        ]);

        try {
            $prompt = "Learn the pixel art style of Everskies, imitate the body shape, facial features, expressions, and clothing. Clothes and accessories of the character in the attached picture to draw a character illustration. The background is transparent, as long as a complete character.";

            $httpRequest = Http::withHeaders([
                'Accept' => 'application/json'
            ]);

            if ($request->hasFile('reference')) {
                $httpRequest = $httpRequest->attach(
                    'reference',
                    file_get_contents($request->file('reference')->getRealPath()),
                    $request->file('reference')->getClientOriginalName()
                );
            }

            $response = $httpRequest->post('http://localhost:5000/generate-image', [
                'prompt' => $prompt
            ]);

            if ($response->failed()) {
                \Log::error("Backend AI Clone failed", [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                return back()->with('error', 'Gagal generate image. Cek backend AI Clone.');
            }

            $data = $response->json();

            if (!isset($data['url'])) {
                \Log::error("Backend AI Clone tidak mengembalikan URL", ['response' => $data]);
                return back()->with('error', 'Backend tidak mengembalikan URL image.');
            }

            $imageUrl = $data['url'];

            // pakai ImageManager instance
            $img = $this->imageManager->make($imageUrl);
            $img->resize($img->width() / 8, $img->height() / 8)
                ->resize($img->width() * 8, $img->height() * 8, false);

            $savePath = 'images/' . uniqid() . '.png';
            $img->save(public_path($savePath));

            return view('result', ['image' => $savePath]);

        } catch (\Exception $e) {
            \Log::error("Generate image error", ['msg' => $e->getMessage()]);
            return back()->with('error', 'Terjadi kesalahan saat generate image.');
        }
    }
}
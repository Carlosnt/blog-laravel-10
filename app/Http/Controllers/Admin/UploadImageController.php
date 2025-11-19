<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use App\Http\Controllers\Controller;
use App\Models\Admin\Category;
use App\Http\Requests\CategoryRequest;
use Illuminate\Support\Facades\Storage;
class UploadImageController extends Controller
{
    // Lista de origens permitidas
    protected $acceptedOrigins = [
        "http://localhost",
        "http://192.168.1.1",
        "http://example.com"
    ];
    public function uploadImage(Request $request)
    {

        // Validar a origem
        if ($request->headers->has('origin')) {
            $origin = $request->header('origin');
            if (!in_array($origin, $this->acceptedOrigins)) {
                return response()->json(['message' => 'Origin Denied'], 403);
            }
            header('Access-Control-Allow-Origin: ' . $origin);
        }

        // Aceitar requisições OPTIONS
        if ($request->isMethod('OPTIONS')) {
            header("Access-Control-Allow-Methods: POST, OPTIONS");
            return response()->noContent();
        }

        // Validação do arquivo
        $validated = $request->validate([
            'file' => 'required|file|image|mimes:gif,jpg,png|max:2048', // Máx: 2MB
        ]);

        $file = $validated['file'];

        // Sanitizar o nome do arquivo
        $extension = $file->getClientOriginalExtension();
        $filename = Str::uuid() . '.' . $extension;
        $path = "images/{$filename}";

        // Salvar o arquivo no diretório especificado
        Storage::disk('public')->putFileAs('images', $file, $filename);

        // URL completa do arquivo salvo
        $url = asset("storage/$path");

        // Retornar resposta em JSON
        return response()->json(['location' => $url]);
    }
}

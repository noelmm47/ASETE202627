<?php

namespace App\Http\Controllers;

use App\Exceptions\MaterialNoEncontradoException;
use App\Repos\MaterialRepo;

class MaterialController extends Controller
{
    public function __construct(private MaterialRepo $repo) {}

    public function index()
    {
        $materiales = $this->repo->findAll();

        return view('materiales.index', compact('materiales'));
    }

    public function show(int $id)
    {
        try {
            $material = $this->repo->findById($id);
        } catch (MaterialNoEncontradoException $e) {
            // Antes: http_response_code(404); exit('Material no encontrado');
            abort(404, $e->getMessage());
        }

        return view('materiales.show', compact('material'));
    }
}
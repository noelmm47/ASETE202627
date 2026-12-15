<?php

namespace App\Http\Controllers;

use App\Exceptions\MaterialNoDisponibleException;
use App\Exceptions\MaterialNoEncontradoException;
use App\Services\PrestamoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PrestamoController extends Controller
{
    public function __construct(private PrestamoService $service) {}

    public function store(Request $request)
    {
        $id = (int) $request->input('material_id', 0);

        try {
            // Dos escrituras (marcar no disponible + registrar el préstamo).
            // Si la segunda falla, la primera se deshace.
            DB::transaction(function () use ($id) {
                // Antes: currentUser()['id']  →  Ahora: auth()->id()
                $this->service->prestar($id, auth()->id());
            });
        } catch (MaterialNoEncontradoException $e) {
            return back()->with('error', $e->getMessage());
        } catch (MaterialNoDisponibleException $e) {
            return back()->with('error', $e->getMessage());
        }

        // Antes: header('Location: /material.php?id=' . $id); exit;
        return redirect()
            ->route('materiales.show', $id)
            ->with('ok', 'Préstamo registrado.');
    }
}
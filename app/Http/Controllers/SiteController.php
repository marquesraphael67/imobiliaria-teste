<?php

namespace App\Http\Controllers;

use App\Models\Imovel;
use App\Models\Bairro;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SiteController extends Controller
{
    public function index()
    {
        $bairros = Bairro::orderBy('ordem')->get();
        return view('site.index', compact('bairros'));
    }

    public function getImoveis(Request $request)
    {
        $query = Imovel::with('bairro')->where('ativo', 1);

        if ($request->categoria && $request->categoria != 'todos') {
            $query->where('status', $request->categoria);
        }

        if ($request->tipo && $request->tipo != 'todos') {
            $query->where('tipo', $request->tipo);
        }

        if ($request->bairro) {
            $query->whereHas('bairro', function($q) use ($request) {
                $q->where('nome', 'like', '%' . $request->bairro . '%');
            });
        }

        if ($request->preco_max) {
            $query->where('valor', '<=', $request->preco_max);
        }

        $imoveis = $query->orderBy('created_at', 'desc')->get();
        
        return response()->json($imoveis);
    }

    public function imovelDetalhe($id)
    {
        $imovel = Imovel::with('bairro')->findOrFail($id);
        return response()->json($imovel);
    }
}
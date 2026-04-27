<?php

namespace App\Http\Controllers;

use App\Models\Imovel;
use App\Models\Bairro;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function dashboard()
    {
        $totalImoveis = Imovel::count();
        $imoveisAtivos = Imovel::where('ativo', 1)->count();
        $valorTotalVenda = Imovel::where('status', 'venda')->sum('valor');
        $bairros = Bairro::orderBy('ordem')->get();
        
        return view('admin.dashboard', compact('totalImoveis', 'imoveisAtivos', 'valorTotalVenda', 'bairros'));
    }

    public function getImoveis()
    {
        $imoveis = Imovel::with('bairro')->orderBy('created_at', 'desc')->get();
        return response()->json($imoveis);
    }

    public function saveImovel(Request $request)
    {
        try {
            $imovel = new Imovel();
            $imovel->titulo = $request->titulo;
            $imovel->valor = $request->valor;
            $imovel->bairro_id = $request->bairro_id;
            $imovel->tipo = $request->tipo;
            $imovel->status = $request->status;
            $imovel->quartos = $request->quartos ?? 1;
            $imovel->banheiros = $request->banheiros ?? 1;
            $imovel->area = $request->area ?? 50;
            $imovel->descricao = $request->descricao;
            $imovel->ativo = 1;
            
            // Processar upload das imagens
            $imagensPath = [];
            if ($request->hasFile('imagens')) {
                foreach ($request->file('imagens') as $imagem) {
                    if ($imagem->isValid()) {
                        $path = $imagem->store('imoveis', 'public');
                        $imagensPath[] = $path;
                    }
                }
                $imovel->imagens = implode(',', $imagensPath);
            }
            
            $imovel->save();
            
            return response()->json(['success' => true, 'message' => 'Imóvel cadastrado com sucesso!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
        }
    }

    public function updateImovel(Request $request, $id)
    {
        try {
            $imovel = Imovel::findOrFail($id);
            $imovel->titulo = $request->titulo;
            $imovel->valor = $request->valor;
            $imovel->bairro_id = $request->bairro_id;
            $imovel->tipo = $request->tipo;
            $imovel->status = $request->status;
            $imovel->quartos = $request->quartos;
            $imovel->banheiros = $request->banheiros;
            $imovel->area = $request->area;
            $imovel->descricao = $request->descricao;
            
            // Processar novas imagens
            if ($request->hasFile('imagens')) {
                // Apagar imagens antigas
                if ($imovel->imagens) {
                    $imagensAntigas = explode(',', $imovel->imagens);
                    foreach ($imagensAntigas as $img) {
                        Storage::disk('public')->delete(trim($img));
                    }
                }
                
                // Salvar novas imagens
                $imagensPath = [];
                foreach ($request->file('imagens') as $imagem) {
                    if ($imagem->isValid()) {
                        $path = $imagem->store('imoveis', 'public');
                        $imagensPath[] = $path;
                    }
                }
                $imovel->imagens = implode(',', $imagensPath);
            }
            
            $imovel->save();
            
            return response()->json(['success' => true, 'message' => 'Imóvel atualizado!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
        }
    }

    public function deleteImovel($id)
    {
        try {
            $imovel = Imovel::findOrFail($id);
            
            // Apagar as imagens do servidor
            if ($imovel->imagens) {
                $imagens = explode(',', $imovel->imagens);
                foreach ($imagens as $img) {
                    Storage::disk('public')->delete(trim($img));
                }
            }
            
            $imovel->delete();
            return response()->json(['success' => true, 'message' => 'Imóvel deletado!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
        }
    }

    public function toggleStatus($id)
    {
        try {
            $imovel = Imovel::findOrFail($id);
            $imovel->ativo = $imovel->ativo == 1 ? 0 : 1;
            $imovel->save();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
        }
    }

    public function getBairros()
    {
        $bairros = Bairro::orderBy('ordem')->get();
        return response()->json($bairros);
    }

    public function saveBairro(Request $request)
    {
        try {
            $bairro = new Bairro();
            $bairro->nome = $request->nome;
            $bairro->ordem = Bairro::count() + 1;
            $bairro->save();
            
            return response()->json(['success' => true, 'message' => 'Bairro adicionado!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
        }
    }

    public function deleteBairro($id)
    {
        try {
            Bairro::findOrFail($id)->delete();
            return response()->json(['success' => true, 'message' => 'Bairro deletado!']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Erro: ' . $e->getMessage()]);
        }
    }
}
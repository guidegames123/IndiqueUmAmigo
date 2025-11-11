<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IndicacaoModel;

class IndicacaoController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'email' => 'required|email|unique:indicacoes,email',
            'telefone' => 'required|string|max:20',
        ]);

        $indicacao = IndicacaoModel::create($data);

        return response()->json(['message' => 'Indicação cadastrada com sucesso!', 'data' => $indicacao], 200);
    }

    public function index()
    {
        return response()->json(IndicacaoModel::all(), 200);
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use Exception;
use Illuminate\Http\Request;

class ConsultationsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $consultations = Consultation::all();
        return view('consultations.index', compact('consultations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('consultations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        try {
            $consultation = new Consultation;
            $consultation->status = 1;
            $consultation->fill($request->all());
            $consultation->save();
            return redirect()
                ->route('consultations.index')
                ->with('success', 'Dados salvo com sucesso.');
        } catch (Exception $e) {
            return 'Houve um erro no banco de dados';
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Consultation $consultation)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Consultation $consultation)
    {
        $dados = [
            'padrao' => 'Padrão',
            'retorno' => 'Retorno',
            'cancelado' => 'Cancelado'
        ];
        $options = '';
        foreach($dados as $key => $dado) {
            if ($key == $consultation->tipos) {
                $options .= '<option selected>' . $dado . '</option>';
            } else {
                $options .= '<option>' . $dado . '</option>';
            }
        }

        return view('consultations.edit', compact('consultation', 'options'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Consultation $consultation)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Consultation $consultation)
    {
        //
        $consultation->delete();
        return redirect()
            ->route('consultations.index')
            ->with('success', 'Deu certo excluir fulano...');
    }
}

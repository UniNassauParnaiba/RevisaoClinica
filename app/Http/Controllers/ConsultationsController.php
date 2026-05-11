<?php

namespace App\Http\Controllers;

use App\Actions\ConsultationsCreate;
use App\Models\Consultation;
use App\Services\OptionsSelectedServices;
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
            
            $consultation = ConsultationsCreate::execute($request->all());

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
        $options = (new OptionsSelectedServices($consultation))->_html;
        return view('consultations.edit', compact('consultation', 'options'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Consultation $consultation)
    {
        //
        try {
            $consultation->valor = $request->valor;
            $consultation->save();
            return redirect()
                ->route('consultations.index')
                ->with('success', 'Dados atualizados com sucesso.');
        } catch(Exception $e) {
            return redirect()
                ->withInput()
                ->with('success', 'Falha ao cadastrar recurso');
            return $e->getMessage();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Consultation $consultation)
    {
    }
}

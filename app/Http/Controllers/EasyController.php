<?php

namespace App\Http\Controllers;

use App\Models\Easy;
use App\Http\Requests\EasyRequest;

class EasyController extends Controller
{
    protected $easy;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $easies = Easy::all();
        return view('easy.index', compact('easies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('easy.form');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(EasyRequest $request)
    {
        try{
        $data = [
            'name' => $request->nome,
            'descricao' => $request->descricao,
        ];

        Easy::create($data);

        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->withInput()
                ->withErrors(['error' => 'Erro ao salvar o registro: ' . $e->getMessage()]);
        }

        return redirect()
        ->route('easy.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(EasyRequest $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function getApi()
    {
        $easies = Easy::all();
        return response()->json($easies);
    }
}

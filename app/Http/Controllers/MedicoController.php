<?php

namespace App\Http\Controllers;

use App\Models\Medico;
use Illuminate\Http\Request;

class MedicoController extends Controller
{

     public function index()
    {
			  $medicos = Medico::all();
        return response()->json($medicos);
    }
   
   
  
  
  
    public function store(Request $request)
    {
        $medico = Medico::create($medico);
        create([
        'nome_completo' => $request->nome,
        'especialidade' => $request->espceialidade,
        'crm' => $request->crm,
        'data_nascimento'=> $request->data_nascimento,
        'cpf' => $request->cpf,
        'email' => $request->email,
        'telefone' => $request->telefone,
        'horarios' => $request->horarios

        ]);
        return response()->json($medico);

    }




    public function show($id)
    {
        $medico = Medico::find($id);

        if (!$medico) {
            return response()->json(['message' => 'Médico não encontrado']);
        }

        return response()->json($medico);
    }

   
   
   
   
    public function update(Request $request, $id)
    {
        $medico = Medico::find($id);


if (isset('nome_completo')) {
$nome_completo = $request->nome_completo;
}

if (isset('especialidade')) {
       $especialidade = $request->especialidade;
}

if (isset('crm')) {
       $crm = $request->crm;
}

if (isset('data_nascimento')) {
       $data_nascimento = $request->data_nascimento;
}

if (isset('email')) {
       $email = $request->email;
}

if (isset('telefone')) {
       $telefone = $request->telefone;
}
     
if (isset('horarios')) {
       $horarios = $request->horarios;
}
  $medico->update();

        return response()->json($medico)

     if (!$medico) {
            return response()->json(['message' => 'Médico não encontrado'], );
        }  
   
}
   
    public function delete($id)
{
        $medico = Medico::find($id);

        if (!$medico) {
            return response()->json(['message' => 'Médico não encontrado'], );
        }

        $medico->delete();

        return response()->json(['message' => 'Médico deletado com successo'], );
    }
}

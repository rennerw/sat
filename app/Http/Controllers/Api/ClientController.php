<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Client\StoreRequest;
use App\Http\Requests\Client\UpdateRequest;
use App\Models\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;

class ClientController extends Controller
{

    public function list(){
        try{ 
            return Client::all();
        }
        catch(\Exception $e){
            Log::error('Falha ao cadastrar Cliente '.$e->getCode()." ".$e->getFile().`({$e->getLine()}) `."Msg: ".$e->getMessage());
            return response()->json([
                'message' => 'Erro ao buscar clientes'
            ], 500);
        }
    }

    
     /**
     * StoreRequest $request: valida entrada
     */
    public function store(StoreRequest $request){
        $cliente = new Client( $request->validated() );        

        DB::beginTransaction();
        try{
            $cliente->save();
            DB::commit();

            Log::info('Sucesso ao cadastrar cliente :json', ['json' => $cliente->toArray()]);

            return response()->json([
                'message' => 'Sucesso ao adicionar o cliente',
                'data' => $cliente,
            ]);
        }
        catch(\Exception $e){
            DB::rollback();
            Log::error('Falha ao cadastrar Cliente '.$e->getCode()." ".$e->getFile().`({$e->getLine()}) `."Msg: ".$e->getMessage());
            return response()->json([
                'message' => 'Erro ao cadastrar cliente',
                'data' => $cliente->toJson()
            ], 500);
        }
    }

     /**
     * Request $request: valida entrada
     * Client $client: model binding, nome deve ser igual no routes/api.php
     */
    public function show(Request $request, Client $client){
        try{
            Log::info('Usuário :user buscando cliente :json', ['user' => $request->user()->id, 'json' => $client->toArray()]);

            return response()->json([
                'message' => 'Sucesso ao buscar o cliente',
                'data' => $client,
            ]);
        }
        catch(\Exception $e){
            Log::error('Falha ao visualizar Cliente '.$e->getCode()." ".$e->getFile().`({$e->getLine()}) `."Msg: ".$e->getMessage());
            return response()->json([
                'message' => 'Erro ao buscar cliente'
            ], 500);
        }
    }

    /**
     * UpdateRequest $request: valida entrada
     * Client $client: model binding, nome deve ser igual no routes/api.php
     */
    public function update(UpdateRequest $request, Client $client){
        DB::beginTransaction();
        try{
            $client->update($request->validated());

            DB::commit();

            Log::info('Sucesso ao atualizar cliente :json', ['json' => $client->toArray()]);

            return response()->json([
                'message' => 'Sucesso ao atualizar cliente',
                'data' => $client,
            ]);
        }
        catch(\Exception $e){
            DB::rollback();
            Log::error('Falha ao atualizar cliente '.$e->getCode()." ".$e->getFile().`({$e->getLine()}) `."Msg: ".$e->getMessage());
            return response()->json([
                'message' => 'Erro ao atualizar cliente'
            ], 500);
        }
    }

    public function destroy(Request $request, Client $client){
        DB::beginTransaction();
        try{
            $client->delete();

            DB::commit();

            Log::info('Sucesso ao excluir cliente :json', ['json' => $client->toArray()]);

            return response()->json([
                'message' => 'Sucesso ao excluir cliente',
                'data' => $client,
            ], 200);
        }
        catch(\Exception $e){
            //DB::rollback();
            Log::error('Falha ao excluir cliente '.$e->getCode()." ".$e->getFile().`({$e->getLine()}) `."Msg: ".$e->getMessage());
            return response()->json([
                'message' => 'Erro ao excluir cliente',
            ], 500);
        }

    }
}

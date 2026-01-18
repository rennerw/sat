<?php

namespace App\Http\Controllers;

use App\Http\Requests\Client\UpdateRequest;
use App\Http\Requests\Client\StoreRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Client;
use Exception;
use SweetAlert2\Laravel\Swal;

class ClientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //$clientes = Client::paginate(10);

        return view('cliente.index');
    }

    public function dataTable(Request $request){
        try {
            $total = $request->length;
            $pagina = $request->start / $total;
            $page = $pagina + 1;
            $search = $request->search['value'] ?? null;
    
            $builder = Client::select('*');
            
            $colunas[1] = 'id';
            $colunas[2] = 'nome';
            $colunas[3] = 'cpf';
            $colunas[4] = 'email';
            $colunas[5] = 'endereco';

            if(!empty($search)){
                $builder->where('nome', 'like', '%'.$search.'%');
            }
            if (!empty($colunas[$request->order[0]['column']])) {
                $coluna = $colunas[$request->order[0]['column']] ?? 0;
                $ordem = $request->order[0]['dir'] ?? 'asc';
                $builder->orderBy($coluna, $ordem);
            }
            
            $clientes = $builder->paginate($total, '*', 'page', $page);

            $result = [
                "draw" => $request->draw,
                "recordsTotal" => $clientes->total(),
                "recordsFiltered" => $clientes->total(),
                "data" => $clientes->toArray()['data'],
            ];
    
            return response()->json($result);
        }
        catch(\Exception $e){
            Log::error('Falha buscar datatable '.$e->getCode()." ".$e->getFile().`({$e->getLine()}) `."Msg: ".$e->getMessage());
            if(env('APP_ENV') === 'local'){ dd($e); }
            return abort('500');
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("cliente.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRequest $request)
    {
        $cliente = new Client( $request->all() );        

        DB::beginTransaction();
        try{
            $cliente->save();
            DB::commit();

            Log::info("Sucesso ao adicionar o cliente: :json", ['json' => $cliente->toJson()]);

            Swal::fire([
                'title' => 'Sucesso',
                'text' => 'Cliente atualizado com sucesso',
                'icon' => 'success',
                'confirmButtonText' => 'OK'
            ]
            );
            
            return redirect()->route('home');
        }
        catch(Exception $e){
            DB::rollback();
            Log::error('Falha ao criar Cliente '.$e->getCode()." ".$e->getFile().`({$e->getLine()}) `." Msg: ".$e->getMessage());
            //if(env('APP_ENV') === 'local'){ dd($e); }
            Swal::fire([
                'title' => 'Erro',
                'text' => 'Fala ao criar cliente',
                'icon' => 'error',
                'confirmButtonText' => 'OK'
            ]
            );
            return redirect()->route('home');
        }
        


    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $cliente = Client::findOrFail($id);

        return view('cliente.edit', compact('cliente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRequest $request, Client $client){
        DB::beginTransaction();
        try{
            $client->update($request->validated());

            DB::commit();

            Log::info('Sucesso ao atualizar cliente :json', ['json' => $client->toArray()]);

            Swal::fire([
                'title' => 'Sucesso',
                'text' => 'Cliente adicionado com sucesso',
                'icon' => 'success',
                'confirmButtonText' => 'OK'
            ]
            );
            
            return redirect()->route('cliente.index');
        }
        catch(\Exception $e){
            DB::rollback();
            Log::error('Falha ao atualizar cliente '.$e->getCode()." ".$e->getFile().`({$e->getLine()}) `." Msg: ".$e->getMessage());
            //if(env('APP_ENV') === 'local'){ dd($e); }
            Swal::fire([
                'title' => 'Erro',
                'text' => 'Falha ao atualizar cliente',
                'icon' => 'error',
                'confirmButtonText' => 'OK'
            ]
            );
            return redirect()->route('home');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Client $client)
    {
        DB::beginTransaction();
        try{
            $client->delete();

            DB::commit();

            Log::info('Sucesso ao excluir cliente :json', ['json' => $client->toArray()]);

            Swal::fire([
                'title' => 'Sucesso',
                'text' => 'Cliente excluído com sucesso',
                'icon' => 'success',
                'confirmButtonText' => 'OK'
            ]
            );
            
            return redirect()->route('home');
        }
        catch(\Exception $e){
            DB::rollback();
            Log::error('Falha ao atualizar Cliente '.$e->getCode()." ".$e->getFile().`({$e->getLine()}) `." Msg: ".$e->getMessage());
            //if(env('APP_ENV') === 'local'){ dd($e); }
            Swal::fire([
                'title' => 'Erro',
                'text' => 'Falha ao excluir cliente',
                'icon' => 'error',
                'confirmButtonText' => 'OK'
            ]
            );
            return redirect()->route('home');
        }
    }
}

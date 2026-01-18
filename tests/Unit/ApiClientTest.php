<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Models\User;
use App\Models\Client;
use Laravel\Passport\Passport;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ApiClientTest extends TestCase
{
    use RefreshDatabase;
    private User $user;
    private $cliente;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        Passport::actingAs($this->user, ['read','write'], 'api');

    }
    /**
     * A basic unit test example.
     */
    public function test_example(): void
    {
        $this->assertTrue(true);
    }

    public function test_lista_clientes(): void
    {
        $response = $this->getJson('/api/clientes',[
            'Content-Type' => 'application/json',
            'Accept' => 'application/json'
        ]);
        
        $response->assertStatus(200);
    }

    public function test_cadastrar_cliente(): void
    {
        $cliente = Client::factory()->make();

        $response = $this->postJson('/api/cliente', $cliente->toArray(), [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json'
        ]);

        $response->assertStatus(200);
    }
    
    public function test_visualizar_cliente():void{
        $client = Client::factory()->create();
        $this->cliente = $client;

        $response = $this->getJson("/api/cliente/{$client->id}", [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json'
        ]);
        $response->assertStatus(200);
    }

    public function test_atualizar_cliente():void
    {
        $cliente = Client::factory()->create();
        $this->cliente = $cliente;
        $cliente->nome = "Nome Atualizado Bomba Patch 2026 com Neymar no Santos e casado";


        $response = $this->putJson('/api/cliente/'.$cliente->id, $cliente->toArray(), [
            'Content-Type' => 'application/json',
            'Accept' => 'application/json'
        ]);

        
        $response->assertStatus(200)->assertJsonPath('data.nome', 'NOME ATUALIZADO BOMBA PATCH 2026 COM NEYMAR NO SANTOS E CASADO');;
    }

    public function test_remover_cliente():void
    {
        $client = Client::factory()->create();

        $response = $this->deleteJson("/api/cliente/{$client->id}");

        $response->assertStatus(200);
        $this->assertEmpty(Client::find($client->id));
        $this->assertDatabaseMissing('clients', [
            'id' => $client->id,
        ]);
    }

    protected function tearDown(): void{
        
        $this->user->delete();

        parent::tearDown();
    }
}

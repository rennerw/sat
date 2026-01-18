<?php

namespace Database\Factories;

use Normalizer;
use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;
use Faker\Factory as Faker;
use Faker\Provider\pt_BR\Person;
use Faker\Provider\pt_BR\Address;
use Faker\Provider\pt_BR\PhoneNumber;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Client>
 */
class ClientFactory extends Factory
{
    protected $model = Client::class;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {   
        $faker = Faker::create();
        $faker->addProvider(new Person($faker));
        $faker->addProvider(new Address($faker));
        $faker->addProvider(new PhoneNumber($faker));
        $nome = $faker->name();
        $emailNormalizado = normalizer_normalize(explode(" ", $nome)[0].explode(" ", $nome)[1], Normalizer::FORM_D);
        $semAcento = preg_replace('/\p{Mn}/u', '', $emailNormalizado);

        return [
            'nome' => $nome,
            'cpf' => $faker->cpf(),
            'telefone' => str_replace(" ", "",$faker->cellphoneNumber()),
            'email' => strtolower($semAcento)."@dominio.com.br",
            'cep' => "04268-020",
            'rua' => $faker->streetName(),
            'bairro' => $faker->word(),
            'numero' => $faker->buildingNumber(),
            'complemento' => null,
            'cidade' => $faker->city(),
            'uf' => $faker->stateAbbr(),
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;
    protected $table = 'clients';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nome',
        'cpf',
        'telefone',
        'email',
        'cep',
        'rua',
        'bairro',
        'numero',
        'complemento',
        'cidade',
        'uf'
    ];
    protected $appends = ['endereco'];

    protected function nome(): Attribute {
        return Attribute::make( 
            set: fn( mixed $value, array $attrs) => strtoupper($value)
        );
    }

    protected function cpf(): Attribute {
        return Attribute::make( 
            get: fn( mixed $value, array $attrs) => preg_replace("/(\d{3})(\d{3})(\d{3})(\d{2})/", "$1.$2.$3-$4", $value),
            set: fn( mixed $value, array $attrs) => preg_replace("/(\d{3})(\d{3})(\d{3})(\d{2})/", "$1.$2.$3-$4", $value)
        );
    }

    protected function endereco(): Attribute {
        return Attribute::make( get: fn( mixed $value, array $attrs) => 
            ($this->rua ?? '')
            . ' nº ' . ($this->numero ?? '')
            . ', ' . ($this->bairro ?? '')
            . ($this->complemento ? ', '.$this->complemento : '')
        );
    }

}

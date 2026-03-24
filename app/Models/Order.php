<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    //Liberando os campos que podemos preencher via codigo
    protected $fillable = ['user_id', 'mp_id', 'price', 'status'];

    //Criando a relaçao: Um pedido pertence a um usuario
    public function user(){
        return $this->belongsTo(User::class);
    }
}

<?php

namespace App\Repositories;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserRepository
{
    /**
     * @var User
     */
    private $usuario;

    private $projetoRepository;

    private $funcaoRepository;

    public function __construct(User $usuario)
    {
        $this->usuario           = $usuario;
    }

    public static function create(array $dados)
    {
        $usuarioExistente = User::where('email', $dados['email'])->first();

        if($usuarioExistente != null){
            throw new \Exception('Já existe um usuário com o login especificado.');
        }

        $dados['password'] = Hash::make($dados['password']);

        $usuarioCriado = User::create($dados);

        return $usuarioCriado;
    }

    public static function update(array $dados)
    {
        $usuarioAtualizado = User::where('id', $dados['id'])
            ->update($dados);

        return $usuarioAtualizado;
    }

    public static function delete(int $id)
    {
        $usuarioExcluido = User::where('id',$id)
            ->delete();

        return $usuarioExcluido;
    }

    public static function findById(int $id)
    {
        return User::where('id', $id)->get()[0];
    }

    public static function findByEmail(string $email)
    {
        return User::where('email', $email)->first();
    }

    public static function index()
    {
        return User::all();
    }
}

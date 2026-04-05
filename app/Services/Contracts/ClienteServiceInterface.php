<?php

namespace App\Services\Contracts;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Collection;

interface ClienteServiceInterface
{
    public function listarTodos(): Collection;

    public function buscarPorId(int $id): Cliente;

    public function criar(array $data): Cliente;

    public function atualizar(int $id, array $data): Cliente;

    public function remover(int $id): void;
}

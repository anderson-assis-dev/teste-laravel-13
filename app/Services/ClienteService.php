<?php

namespace App\Services;

use App\Models\Cliente;
use App\Repositories\Contracts\ClienteRepositoryInterface;
use App\Services\Contracts\ClienteServiceInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ClienteService implements ClienteServiceInterface
{
    public function __construct(
        private readonly ClienteRepositoryInterface $repository
    ) {}

    public function listarTodos(): Collection
    {
        return $this->repository->all();
    }

    public function buscarPorId(int $id): Cliente
    {
        $cliente = $this->repository->findById($id);

        if (! $cliente) {
            throw new ModelNotFoundException("Cliente com id {$id} não encontrado.");
        }

        return $cliente;
    }

    public function criar(array $data): Cliente
    {
        return $this->repository->create($data);
    }

    public function atualizar(int $id, array $data): Cliente
    {
        $cliente = $this->buscarPorId($id);

        return $this->repository->update($cliente, $data);
    }

    public function remover(int $id): void
    {
        $cliente = $this->buscarPorId($id);

        $this->repository->delete($cliente);
    }
}

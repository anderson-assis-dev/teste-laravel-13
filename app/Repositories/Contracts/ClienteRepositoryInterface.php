<?php

namespace App\Repositories\Contracts;

use App\Models\Cliente;
use Illuminate\Database\Eloquent\Collection;

interface ClienteRepositoryInterface
{
    public function all(): Collection;

    public function findById(int $id): ?Cliente;

    public function create(array $data): Cliente;

    public function update(Cliente $cliente, array $data): Cliente;

    public function delete(Cliente $cliente): bool;
}

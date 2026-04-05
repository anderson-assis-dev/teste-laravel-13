<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreClienteRequest;
use App\Http\Requests\UpdateClienteRequest;
use App\Http\Resources\ClienteResource;
use App\Services\Contracts\ClienteServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class ClienteController extends Controller
{
    public function __construct(
        private readonly ClienteServiceInterface $service
    ) {}

    public function index(): AnonymousResourceCollection
    {
        return ClienteResource::collection($this->service->listarTodos());
    }

    public function show(int $id): ClienteResource
    {
        return new ClienteResource($this->service->buscarPorId($id));
    }

    public function store(StoreClienteRequest $request): JsonResponse
    {
        $cliente = $this->service->criar($request->validated());

        return (new ClienteResource($cliente))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateClienteRequest $request, int $id): ClienteResource
    {
        return new ClienteResource($this->service->atualizar($id, $request->validated()));
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->remover($id);

        return response()->json(null, 204);
    }
}

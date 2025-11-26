<?php

namespace App\Service;

use App\Repository\ProductRepository;
use App\Validation\ProductValidator;

class ProductService
{
    private ProductRepository $repository;
    private ProductValidator $validator;

    public function __construct()
    {
        $this->repository = new ProductRepository();
        $this->validator = new ProductValidator();
    }

    public function listProducts(): array
    {
        return $this->repository->findAll();
    }

    public function getProduct(int $id): ?array
    {
        return $this->repository->findById($id);
    }

    /**
     * @param array $data Parsed input data.
     * @return array [bool $ok, array $resultOrErrors]
     */
    public function createProduct(array $data): array
    {
        $errors = $this->validator->validateCreate($data);
        if (!empty($errors)) {
            return [false, $errors];
        }

        $id = $this->repository->create(trim((string)$data['name']));

        return [true, ['id' => $id, 'name' => trim((string)$data['name'])]];
    }

    // TODO (CRUD EXTENSION): Add updateProduct(int $id, array $data): array
    // TODO (CRUD EXTENSION): Add deleteProduct(int $id): bool
}



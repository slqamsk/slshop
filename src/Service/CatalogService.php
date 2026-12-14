<?php
declare(strict_types=1);
namespace App\Service;

use App\Exception\ProductNotFound;
use App\Exception\ValidationException;
use App\Repository\ProductRepository;

class CatalogService
{
    public function __construct(private ProductRepository $products) {}

    public function getPage(int $page, int $perPage = 10): array
    {
        $page   = max(1, $page);
        $offset = ($page - 1) * $perPage;
        return $this->products->findPage($perPage, $offset);
    }

    public function count(): int { return $this->products->count(); }

    public function pageCount(int $perPage = 10): int
    {
        return max(1, (int) ceil($this->count() / $perPage));
    }

    public function get(int $id): array
    {
        $p = $this->products->findById($id);
        if ($p === null) throw new ProductNotFound("Товар #{$id} не найден");
        return $p;
    }

    public function create(string $name, string $description, string $price, int $stock): int
    {
        $this->validate($name, $price, $stock);
        return $this->products->create($name, $description, $price, $stock);
    }

    public function update(int $id, string $name, string $description, string $price, int $stock): void
    {
        $this->validate($name, $price, $stock);
        $this->products->update($id, $name, $description, $price, $stock);
    }

    public function updateStock(int $id, int $stock): void
    {
        if ($stock < 0) throw new ValidationException(['stock' => 'Остаток не может быть отрицательным']);
        $this->products->updateStock($id, $stock);
    }

    private function validate(string $name, string $price, int $stock): void
    {
        $errors = [];
        if (trim($name) === '') $errors['name'] = 'Название обязательно';
        if (!is_numeric($price) || (float) $price < 0) $errors['price'] = 'Цена должна быть неотрицательной';
        if ($stock < 0) $errors['stock'] = 'Остаток не может быть отрицательным';
        if ($errors) throw new ValidationException($errors);
    }
}
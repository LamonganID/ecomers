<?php

namespace App\Products;

use App\Models\Products;
use Illuminate\Support\Collection;

class ProductStore
{
    private static $instance = null;
    private Collection $products;
    private array $listeners = [];

    private function __construct()
    {
        $this->products = collect();
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function getProducts(): Collection
    {
        return $this->products;
    }

    public function loadProducts(): void
    {
        $this->products = Products::with(['category', 'varians'])->get();
        $this->emitChange();
    }

    public function addProduct(array $productData): void
    {
        $product = Products::create($productData);
        $this->products->push($product);
        $this->emitChange();
    }

    public function updateProduct(int $id, array $productData): void
    {
        $product = Products::find($id);
        $product->update($productData);
        $this->loadProducts();
        $this->emitChange();
    }

    public function deleteProduct(int $id): void
    {
        Products::destroy($id);
        $this->products = $this->products->filter(function ($product) use ($id) {
            return $product->id !== $id;
        });
        $this->emitChange();
    }

    public function addChangeListener(callable $listener): void
    {
        $this->listeners[] = $listener;
    }

    public function removeChangeListener(callable $listener): void
    {
        $this->listeners = array_filter($this->listeners, function ($l) use ($listener) {
            return $l !== $listener;
        });
    }

    private function emitChange(): void
    {
        foreach ($this->listeners as $listener) {
            call_user_func($listener);
        }
    }
}
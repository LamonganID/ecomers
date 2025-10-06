<?php

namespace App\Products;

class ProductDispatcher
{
    private static $instance = null;
    private ProductStore $store;

    private function __construct()
    {
        $this->store = ProductStore::getInstance();
    }

    public static function getInstance(): self
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function dispatch(array $action): void
    {
        switch ($action['type']) {
            case ProductActions::LOAD_PRODUCTS:
                $this->store->loadProducts();
                break;

            case ProductActions::ADD_PRODUCT:
                $this->store->addProduct($action['payload']);
                break;

            case ProductActions::UPDATE_PRODUCT:
                $this->store->updateProduct(
                    $action['payload']['id'],
                    $action['payload']['data']
                );
                break;

            case ProductActions::DELETE_PRODUCT:
                $this->store->deleteProduct($action['payload']);
                break;
        }
    }
}
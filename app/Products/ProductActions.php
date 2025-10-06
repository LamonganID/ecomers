<?php

namespace App\Products;

class ProductActions
{
    public const LOAD_PRODUCTS = 'LOAD_PRODUCTS';
    public const ADD_PRODUCT = 'ADD_PRODUCT';
    public const UPDATE_PRODUCT = 'UPDATE_PRODUCT';
    public const DELETE_PRODUCT = 'DELETE_PRODUCT';

    public static function loadProducts(): array
    {
        return [
            'type' => self::LOAD_PRODUCTS
        ];
    }

    public static function addProduct(array $productData): array
    {
        return [
            'type' => self::ADD_PRODUCT,
            'payload' => $productData
        ];
    }

    public static function updateProduct(int $id, array $productData): array
    {
        return [
            'type' => self::UPDATE_PRODUCT,
            'payload' => [
                'id' => $id,
                'data' => $productData
            ]
        ];
    }

    public static function deleteProduct(int $id): array
    {
        return [
            'type' => self::DELETE_PRODUCT,
            'payload' => $id
        ];
    }
}
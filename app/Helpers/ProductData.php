<?php

namespace App\Helpers;

class ProductData
{
    public static function getProducts()
    {
        return [
            // ✅ Tops
            [
                'id' => 5,
                'name' => 'Summer Top',
                'price' => 3000,
                'image' => '/images/navybluetop.png',
                'images' => [
                    '/images/navybluetop.png',
                    '/images/beige top.png',
                    '/images/pink top.png',
                ],
                'category' => 'tops',
                'size' => ['XS', 'S', 'M', 'L', 'XL'],
                'badge' => 'Bestseller',
            ],
            [
                'id' => 6,
                'name' => 'Beige Lacy Top',
                'price' => 3500,
                'image' => '/images/beige lacytop.png',
                'images' => [
                    '/images/beige lacytop.png',
                    'https://images.unsplash.com/photo-1544441893-675973e31985?...',
                ],
                'category' => 'tops',
                'size' => ['XS', 'S', 'M', 'L'],
                'badge' => 'Bestseller',
            ],
            [
                'id' => 7,
                'name' => 'Burgundy Top',
                'price' => 2500,
                'image' => '/images/burgundy top.png',
                'images' => [
                    'https://images.unsplash.com/photo-1602185335134-2d072c07703c?...',
                    'https://images.unsplash.com/photo-1544441893-675973e31985?...',
                ],
                'category' => 'tops',
                'size' => ['S', 'M', 'L', 'XL'],
                'isNew' => true,
            ],
            [
                'id' => 8,
                'name' => 'Knit Sweater',
                'price' => 105,
                'image' => 'https://images.unsplash.com/photo-1621341103818-01dada8c6ef8?...',
                'images' => [
                    'https://images.unsplash.com/photo-1621341103818-01dada8c6ef8?...',
                    'https://images.unsplash.com/photo-1544441893-675973e31985?...',
                ],
                'category' => 'tops',
                'size' => ['XS', 'S', 'M', 'L'],
            ],

            // ✅ Dresses
            [
                'id' => 9,
                'name' => 'Maxi Wrap Dress',
                'price' => 5200,
                'image' => '/images/green maxi dress.png',
                'images' => [
                    '/images/green maxi dress.png',
                    '/images/green maxi dress back.png',
                    '/images/baby pink maxi dress back.png',
                ],
                'category' => 'dresses',
                'size' => ['XS', 'S', 'M', 'L', 'XL'],
                'badge' => 'Bestseller',
            ],
            [
                'id' => 11,
                'name' => 'Light Blue Sundress',
                'price' => 3800,
                'image' => '/images/ligh blue sundress.png',
                'images' => [
                    '/images/ligh blue sundress.png',
                    'https://images.unsplash.com/photo-1618434958571-459c9c972ae8?...',
                ],
                'category' => 'dresses',
                'size' => ['S', 'M', 'L', 'XL'],
                'isNew' => true,
            ],
            [
                'id' => 12,
                'name' => 'Elegant Beige Sundress',
                'price' => 4900,
                'originalPrice' => 5500,
                'image' => '/images/beige dress.png',
                'images' => [
                    '/images/beige dress.png',
                    'https://images.unsplash.com/photo-1680968921717-4abbbe793bb3?...',
                ],
                'category' => 'dresses',
                'size' => ['XS', 'S', 'M', 'L'],
                'badge' => 'Sale',
            ],
            [
                'id' => 10,
                'name' => 'Elegant Modest Burgundy Dress',
                'price' => 4700,
                'image' => '/images/burgundy modest dress.png',
                'images' => [
                    'https://images.unsplash.com/photo-1739565502154-3d90b1a0162f?...',
                    'https://images.unsplash.com/photo-1618434958571-459c9c972ae8?...',
                ],
                'category' => 'dresses',
                'size' => ['XS', 'S', 'M', 'L'],
            ],

            // ✅ Pants
            [
                'id' => 1,
                'name' => 'High-Waist Trousers',
                'price' => 5200,
                'image' => '/images/vintage pants.png',
                'images' => [
                    '/images/vintage pants.png',
                    '/images/vintage pants full front.png',
                    '/images/vintage pants back.png',
                ],
                'category' => 'pants',
                'size' => ['XS', 'S', 'M', 'L', 'XL'],
            ],
            [
                'id' => 2,
                'name' => 'Black Wide Pants',
                'price' => 4200,
                'image' => '/images/black wide pants - Copy.png',
                'images' => [
                    '/images/black wide pants - Copy.png',
                ],
                'category' => 'pants',
                'size' => ['XS', 'S', 'M', 'L'],
                'badge' => 'Bestseller',
            ],
            [
                'id' => 3,
                'name' => 'Straight Wide Jeans',
                'price' => 3400,
                'originalPrice' => 4000,
                'image' => '/images/straight wide jeans.png',
                'images' => [
                    '/images/straight wide jeans.png',
                ],
                'category' => 'pants',
                'size' => ['S', 'M', 'L', 'XL'],
                'badge' => 'Sale',
            ],
            [
                'id' => 4,
                'name' => 'Flared Black Jeans',
                'price' => 3800,
                'image' => '/images/black flared jeans.png',
                'images' => [
                    '/images/black flared jeans.png',
                ],
                'category' => 'pants',
                'size' => ['XS', 'S', 'M', 'L'],
            ],
        ];
    }

    public static function getProductsByCategory($category)
    {
        return array_filter(self::getProducts(), fn($product) => $product['category'] === $category);
    }

    public static function getProductById($id)
    {
        foreach (self::getProducts() as $product) {
            if ($product['id'] == $id) {
                return $product;
            }
        }
        return null;
    }
}

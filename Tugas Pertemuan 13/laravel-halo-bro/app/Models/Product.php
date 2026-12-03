<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Product model from the Laravel MVC slide example, backed by an in-memory sample list so Pertemuan 13 runs without a database.
 */
class Product extends Model
{
    /**
     * Return sample catalog rows so the /product/display demo works without database setup.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function sampleCatalog(): array
    {
        return [
            [
                'sku' => 'LRV-101',
                'name' => 'Keyboard Mekanikal Ringkas',
                'category' => 'Periferal',
                'price' => 425000,
                'stock' => 14,
            ],
            [
                'sku' => 'LRV-102',
                'name' => 'Mouse Nirkabel Presisi',
                'category' => 'Periferal',
                'price' => 249000,
                'stock' => 22,
            ],
            [
                'sku' => 'LRV-103',
                'name' => 'Penyangga Laptop Aluminium',
                'category' => 'Aksesoris Meja',
                'price' => 185000,
                'stock' => 9,
            ],
        ];
    }
}

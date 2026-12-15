<?php

declare(strict_types=1);

namespace App\Models;

use App\Services\InventoryService;

/**
 * Pure Product domain model (no SQL/database dependency inside entity).
 */
final class Product
{
    public function __construct(
        public readonly int $id,
        public readonly int $categoryId,
        public readonly string $name,
        public readonly string $slug,
        public readonly ?string $description,
        public readonly float $price,
        public readonly ?float $discountPrice,
        public readonly ?string $mainImage,
        public readonly int $stockQuantity,
        public readonly string $status = 'active',
        public readonly ?string $categoryName = null,
        public readonly ?string $categorySlug = null,
        public readonly ?string $createdAt = null,
        public readonly bool $isFeatured = false,
        public readonly float $ratingAvg = 0.0,
        public readonly int $reviewCount = 0,
        public readonly ?string $sku = null,
        public readonly int $lowStockThreshold = 5,
        public readonly bool $isAvailable = true,
        public readonly ?string $updatedStockAt = null
    ) {
    }

    /**
     * @param array<string, mixed> $row
     */
    public static function fromArray(array $row): self
    {
        $discount = isset($row['discount_price']) && $row['discount_price'] !== null && $row['discount_price'] !== ''
            ? (float) $row['discount_price']
            : null;
        $id = (int) ($row['id'] ?? 0);
        $skuVal = isset($row['sku']) && trim((string) $row['sku']) !== ''
            ? trim((string) $row['sku'])
            : ($id > 0 ? 'JW-' . $id : null);

        return new self(
            id: $id,
            categoryId: (int) ($row['category_id'] ?? 0),
            name: (string) ($row['product_name'] ?? $row['name'] ?? ''),
            slug: (string) ($row['product_slug'] ?? $row['slug'] ?? ''),
            description: isset($row['description']) ? (string) $row['description'] : null,
            price: (float) ($row['price'] ?? 0.0),
            discountPrice: $discount,
            mainImage: isset($row['main_image']) ? (string) $row['main_image'] : null,
            stockQuantity: max(0, (int) ($row['stock_quantity'] ?? 0)),
            status: (string) ($row['status'] ?? 'active'),
            categoryName: isset($row['category_name']) ? (string) $row['category_name'] : null,
            categorySlug: isset($row['category_slug']) ? (string) $row['category_slug'] : null,
            createdAt: isset($row['created_at']) ? (string) $row['created_at'] : null,
            isFeatured: !empty($row['is_featured']),
            ratingAvg: isset($row['rating_avg']) ? round((float) $row['rating_avg'], 1) : 0.0,
            reviewCount: isset($row['review_count']) ? (int) $row['review_count'] : 0,
            sku: $skuVal,
            lowStockThreshold: isset($row['low_stock_threshold']) ? max(0, (int) $row['low_stock_threshold']) : 5,
            isAvailable: !array_key_exists('is_available', $row) || (int) $row['is_available'] === 1,
            updatedStockAt: isset($row['updated_stock_at']) ? (string) $row['updated_stock_at'] : null,
        );
    }

    public function effectivePrice(): float
    {
        if ($this->discountPrice !== null && $this->discountPrice > 0 && $this->discountPrice < $this->price) {
            return $this->discountPrice;
        }

        return $this->price;
    }

    /**
     * @return array{code:string, admin_label:string, storefront_label:string, badge_class:string, storefront_class:string, can_purchase:bool}
     */
    public function stockStatus(): array
    {
        return InventoryService::resolveStatus($this->stockQuantity, $this->lowStockThreshold, $this->isAvailable);
    }

    public function storefrontStockLabel(): string
    {
        return $this->stockStatus()['storefront_label'];
    }

    public function isPurchasable(): bool
    {
        return $this->status === 'active' && $this->stockStatus()['can_purchase'];
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $meta = $this->stockStatus();
        return [
            'id' => $this->id,
            'category_id' => $this->categoryId,
            'name' => $this->name,
            'slug' => $this->slug,
            'sku' => $this->sku,
            'description' => $this->description,
            'price' => $this->price,
            'discount_price' => $this->discountPrice,
            'effective_price' => $this->effectivePrice(),
            'main_image' => $this->mainImage,
            'stock_quantity' => $this->stockQuantity,
            'low_stock_threshold' => $this->lowStockThreshold,
            'is_available' => $this->isAvailable,
            'stock_status' => $meta['code'],
            'stock_label' => $meta['storefront_label'],
            'can_purchase' => $this->isPurchasable(),
            'status' => $this->status,
            'category_name' => $this->categoryName,
            'category_slug' => $this->categorySlug,
            'created_at' => $this->createdAt,
            'is_featured' => $this->isFeatured,
            'rating_avg' => $this->ratingAvg,
            'review_count' => $this->reviewCount,
        ];
    }
}

<?php

declare(strict_types=1);

namespace App\Services;

use App\Exceptions\ResourceNotFoundException;
use App\Models\Category;
use App\Models\Product;
use App\Repositories\CategoryRepository;
use App\Repositories\ProductRepository;
use App\Validators\CatalogQueryValidator;

/**
 * Catalog business service decoupling controllers from validation and repositories.
 */
final class CatalogService
{
    public function __construct(
        private readonly CategoryRepository $categories,
        private readonly ProductRepository $products,
        private readonly CatalogQueryValidator $validator
    ) {
    }

    /**
     * @return list<Category>
     */
    public function listCategories(): array
    {
        return $this->categories->findActiveAll();
    }

    /**
     * @param array<string, mixed> $query
     * @return array{filters:array<string, mixed>, categories:list<Category>, products:list<Product>}
     */
    public function browseProducts(array $query = []): array
    {
        $filters = $this->validator->validate($query);

        return [
            'filters' => $filters,
            'categories' => $this->categories->findActiveAll(),
            'products' => $this->products->findActive($filters),
        ];
    }

    /**
     * Paginates active products safely while preserving valid filters, search, and sort.
     *
     * @param array<string, mixed> $query
     * @return array{
     *     filters:array{category:?string, search:?string, sort:string, limit:int, offset:int},
     *     categories:list<Category>,
     *     products:list<Product>,
     *     total_count:int,
     *     per_page:int,
     *     current_page:int,
     *     total_pages:int
     * }
     */
    public function paginateProducts(array $query = [], int $perPage = 6): array
    {
        $perPage = max(1, min(100, $perPage));

        $category = null;
        if (!empty($query['category'])) {
            $slug = \Core\Helpers\Security::sanitizeSlug((string) $query['category']);
            if ($slug !== '' && strlen($slug) <= 100) {
                $category = $slug;
            }
        }

        $rawSearch = '';
        if (isset($query['q']) && trim((string) $query['q']) !== '') {
            $rawSearch = (string) $query['q'];
        } elseif (isset($query['s']) && trim((string) $query['s']) !== '') {
            $rawSearch = (string) $query['s'];
        }
        $search = $rawSearch !== '' ? \Core\Helpers\Security::sanitizeString($rawSearch, 80) : null;
        if ($search === '') {
            $search = null;
        }

        $allowedSorts = ['newest', 'featured', 'price_asc', 'price_desc', 'name_asc'];
        $sort = strtolower(trim((string) ($query['sort'] ?? 'newest')));
        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'newest';
        }

        $rawPage = \Core\Helpers\Security::sanitizeInt($query['page'] ?? 1, 1);
        $baseFilters = [
            'category' => $category,
            'search' => $search,
        ];

        $totalCount = $this->products->countActive($baseFilters);
        $totalPages = max(1, (int) ceil($totalCount / $perPage));
        $currentPage = max(1, min($totalPages, $rawPage));
        $offset = ($currentPage - 1) * $perPage;

        $filters = [
            'category' => $category,
            'search' => $search,
            'sort' => $sort,
            'limit' => $perPage,
            'offset' => $offset,
        ];

        return [
            'filters' => $filters,
            'categories' => $this->categories->findActiveAll(),
            'products' => $totalCount > 0 ? $this->products->findActive($filters) : [],
            'total_count' => $totalCount,
            'per_page' => $perPage,
            'current_page' => $currentPage,
            'total_pages' => $totalPages,
        ];
    }

    /**
     * @return array{category:Category, products:list<Product>}
     */
    public function getCategoryCatalog(string $slug, array $query = []): array
    {
        $category = $this->categories->findActiveBySlug($slug);
        if ($category === null) {
            throw new ResourceNotFoundException('Category');
        }

        $filters = $this->validator->validate(array_merge($query, ['category' => $category->slug]));
        $products = $this->products->findActive($filters);

        return [
            'category' => $category,
            'products' => $products,
        ];
    }

    public function getProductBySlug(string $slug): Product
    {
        $product = $this->products->findActiveBySlug($slug);
        if ($product === null) {
            throw new ResourceNotFoundException('Product');
        }

        return $product;
    }
}


<?php

declare(strict_types=1);

namespace App\Services;

use PDO;
use Throwable;

/**
 * Service: Inventory & Stock Management
 * Centralized stock status computation, transactional adjustments,
 * audit logging (`inventory_movements`), and dashboard inventory alerts.
 */
final class InventoryService
{
    public const STATUS_IN_STOCK     = 'in_stock';
    public const STATUS_LOW_STOCK    = 'low_stock';
    public const STATUS_OUT_OF_STOCK = 'out_of_stock';
    public const STATUS_UNAVAILABLE  = 'unavailable';

    /**
     * Compute authoritative stock availability status from quantity, threshold & manual availability.
     *
     * @return array{code:string, admin_label:string, storefront_label:string, badge_class:string, storefront_class:string, can_purchase:bool}
     */
    public static function resolveStatus(int $stockQuantity, int $lowStockThreshold, bool $isAvailable): array
    {
        $qty = max(0, $stockQuantity);
        $threshold = max(0, $lowStockThreshold);

        if (!$isAvailable) {
            return [
                'code'             => self::STATUS_UNAVAILABLE,
                'admin_label'      => 'Unavailable',
                'storefront_label' => 'Currently Unavailable',
                'badge_class'      => 'badge-neutral',
                'storefront_class' => 'stock-badge-unavailable',
                'can_purchase'     => false,
            ];
        }

        if ($qty <= 0) {
            return [
                'code'             => self::STATUS_OUT_OF_STOCK,
                'admin_label'      => 'Out of Stock',
                'storefront_label' => 'Sold Out',
                'badge_class'      => 'badge-danger',
                'storefront_class' => 'stock-badge-soldout',
                'can_purchase'     => false,
            ];
        }

        if ($qty <= $threshold) {
            return [
                'code'             => self::STATUS_LOW_STOCK,
                'admin_label'      => 'Low Stock',
                'storefront_label' => 'Only ' . $qty . ' Left',
                'badge_class'      => 'badge-warning',
                'storefront_class' => 'stock-badge-low',
                'can_purchase'     => true,
            ];
        }

        return [
            'code'             => self::STATUS_IN_STOCK,
            'admin_label'      => 'In Stock',
            'storefront_label' => 'In Stock',
            'badge_class'      => 'badge-success',
            'storefront_class' => 'stock-badge-in',
            'can_purchase'     => true,
        ];
    }

    /**
     * Perform an atomic stock / availability / threshold / SKU update and record history.
     *
     * @param string $mode 'increase'|'decrease'|'set'|'availability'|'settings'
     * @return array{success:bool, message?:string, product?:array<string,mixed>, movement?:array<string,mixed>}
     */
    public static function adjustProductInventory(
        PDO $pdo,
        int $productId,
        string $mode,
        int $amount,
        string $reason,
        ?int $adminId = null,
        string $actorName = 'Administrator',
        ?int $lowStockThreshold = null,
        ?bool $isAvailable = null,
        ?string $sku = null
    ): array {
        if ($productId <= 0) {
            return ['success' => false, 'message' => 'Invalid product ID.'];
        }

        $cleanReason = trim($reason);
        if ($cleanReason === '') {
            $cleanReason = 'Manual admin adjustment';
        }
        $cleanReason = mb_substr($cleanReason, 0, 250);
        $actor = mb_substr(trim($actorName) !== '' ? trim($actorName) : 'Administrator', 0, 120);

        $startedTx = !$pdo->inTransaction();
        if ($startedTx) {
            $pdo->beginTransaction();
        }

        try {
            $stmt = $pdo->prepare(
                'SELECT id, product_name, sku, stock_quantity, low_stock_threshold, is_available, status
                 FROM products WHERE id = :id LIMIT 1 FOR UPDATE'
            );
            $stmt->execute([':id' => $productId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row) {
                if ($startedTx && $pdo->inTransaction()) {
                    $pdo->rollBack();
                }
                return ['success' => false, 'message' => 'Product not found.'];
            }

            $prevStock = max(0, (int) $row['stock_quantity']);
            $newStock = $prevStock;
            $delta = max(0, $amount);

            if ($mode === 'increase') {
                $newStock = $prevStock + $delta;
            } elseif ($mode === 'decrease') {
                $newStock = max(0, $prevStock - $delta);
            } elseif ($mode === 'set') {
                $newStock = max(0, $amount);
            }

            $newThreshold = $lowStockThreshold !== null ? max(0, $lowStockThreshold) : max(0, (int) ($row['low_stock_threshold'] ?? 5));
            $newAvail = $isAvailable !== null ? ($isAvailable ? 1 : 0) : ((int) ($row['is_available'] ?? 1) === 1 ? 1 : 0);

            $newSku = trim((string) ($sku !== null ? $sku : ($row['sku'] ?? '')));
            if ($newSku === '') {
                $newSku = 'JW-' . $productId;
            }
            $newSku = mb_substr($newSku, 0, 64);

            $upd = $pdo->prepare(
                'UPDATE products
                 SET stock_quantity = :qty,
                     low_stock_threshold = :thr,
                     is_available = :avail,
                     sku = :sku,
                     updated_stock_at = NOW()
                 WHERE id = :id'
            );
            $upd->execute([
                ':qty'   => $newStock,
                ':thr'   => $newThreshold,
                ':avail' => $newAvail,
                ':sku'   => $newSku,
                ':id'    => $productId,
            ]);

            $changed = $newStock - $prevStock;
            $logMovement = ($changed !== 0) || ($mode === 'availability') || ($mode === 'set') || ($newAvail !== (int) ($row['is_available'] ?? 1));
            $movementRow = null;

            if ($logMovement) {
                $movReason = $cleanReason;
                if ($mode === 'availability' && $changed === 0) {
                    $movReason = ($newAvail === 1 ? 'Reactivated availability' : 'Marked unavailable') . ($cleanReason !== 'Manual admin adjustment' ? ': ' . $cleanReason : '');
                }

                $insMov = $pdo->prepare(
                    'INSERT INTO inventory_movements
                        (product_id, product_name, sku, previous_stock, new_stock, quantity_changed, movement_type, reason, actor_name, admin_id)
                     VALUES
                        (:pid, :pname, :sku, :prev, :newq, :chg, :mtype, :reason, :actor, :aid)'
                );
                $insMov->execute([
                    ':pid'    => $productId,
                    ':pname'  => (string) $row['product_name'],
                    ':sku'    => $newSku,
                    ':prev'   => $prevStock,
                    ':newq'   => $newStock,
                    ':chg'    => $changed,
                    ':mtype'  => 'manual',
                    ':reason' => $movReason,
                    ':actor'  => $actor,
                    ':aid'    => $adminId,
                ]);
                $movId = (int) $pdo->lastInsertId();
                $movementRow = [
                    'id'               => $movId,
                    'product_id'       => $productId,
                    'product_name'     => (string) $row['product_name'],
                    'sku'              => $newSku,
                    'previous_stock'   => $prevStock,
                    'new_stock'        => $newStock,
                    'quantity_changed' => $changed,
                    'movement_type'    => 'manual',
                    'reason'           => $movReason,
                    'actor_name'       => $actor,
                    'created_at'       => date('Y-m-d H:i:s'),
                ];
            }

            if ($startedTx) {
                $pdo->commit();
            }

            $statusMeta = self::resolveStatus($newStock, $newThreshold, $newAvail === 1);

            return [
                'success' => true,
                'message' => 'Inventory updated successfully.',
                'product' => [
                    'id'                  => $productId,
                    'name'                => (string) $row['product_name'],
                    'sku'                 => $newSku,
                    'stock'               => $newStock,
                    'low_stock_threshold' => $newThreshold,
                    'is_available'        => $newAvail === 1,
                    'status_meta'         => $statusMeta,
                ],
                'movement' => $movementRow,
            ];
        } catch (Throwable $e) {
            if ($startedTx && $pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if (strpos($e->getMessage(), 'Duplicate entry') !== false && strpos($e->getMessage(), 'sku') !== false) {
                return ['success' => false, 'message' => 'That SKU code is already assigned to another product.'];
            }
            return ['success' => false, 'message' => 'Failed to update inventory.'];
        }
    }

    /**
     * Fetch recent inventory movement audit history.
     *
     * @return list<array<string, mixed>>
     */
    public static function getMovements(PDO $pdo, int $limit = 150): array
    {
        try {
            $stmt = $pdo->prepare(
                'SELECT id, product_id, product_name, sku, previous_stock, new_stock, quantity_changed,
                        movement_type, reason, actor_name, admin_id, order_id, created_at
                 FROM inventory_movements
                 ORDER BY id DESC
                 LIMIT :lim'
            );
            $stmt->bindValue(':lim', max(1, min(500, $limit)), PDO::PARAM_INT);
            $stmt->execute();
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return is_array($rows) ? $rows : [];
        } catch (Throwable) {
            return [];
        }
    }

    /**
     * Fetch dashboard alerts: Low Stock, Out of Stock, Unavailable, and Recently Updated Inventory.
     *
     * @return array{low_stock:list<array<string,mixed>>, out_of_stock:list<array<string,mixed>>, unavailable:list<array<string,mixed>>, recent_movements:list<array<string,mixed>>}
     */
    public static function getDashboardAlerts(PDO $pdo, int $limitPerGroup = 8): array
    {
        $out = [
            'low_stock'        => [],
            'out_of_stock'     => [],
            'unavailable'      => [],
            'recent_movements' => self::getMovements($pdo, $limitPerGroup),
        ];

        try {
            $sql = 'SELECT p.id, p.product_name AS name, p.sku, p.stock_quantity AS stock,
                           p.low_stock_threshold, p.is_available, p.main_image, c.category_name AS category
                    FROM products p
                    LEFT JOIN categories c ON c.id = p.category_id
                    WHERE p.is_available = 0 OR p.stock_quantity <= p.low_stock_threshold
                    ORDER BY p.is_available ASC, p.stock_quantity ASC, p.id DESC
                    LIMIT 60';
            $rows = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);

            foreach ($rows as $r) {
                $qty = (int) $r['stock'];
                $thr = (int) ($r['low_stock_threshold'] ?? 5);
                $avail = (int) ($r['is_available'] ?? 1) === 1;
                $item = [
                    'id'                  => (int) $r['id'],
                    'sku'                 => (string) ($r['sku'] ?: ('JW-' . $r['id'])),
                    'name'                => (string) $r['name'],
                    'category'            => (string) ($r['category'] ?? 'Jewellery'),
                    'stock'               => $qty,
                    'low_stock_threshold' => $thr,
                    'is_available'        => $avail,
                    'image'               => !empty($r['main_image']) ? (string) $r['main_image'] : 'assets/icons/logo.png?v=4',
                    'status_meta'         => self::resolveStatus($qty, $thr, $avail),
                ];

                if (!$avail) {
                    if (count($out['unavailable']) < $limitPerGroup) {
                        $out['unavailable'][] = $item;
                    }
                } elseif ($qty <= 0) {
                    if (count($out['out_of_stock']) < $limitPerGroup) {
                        $out['out_of_stock'][] = $item;
                    }
                } elseif ($qty <= $thr) {
                    if (count($out['low_stock']) < $limitPerGroup) {
                        $out['low_stock'][] = $item;
                    }
                }
            }
        } catch (Throwable) {
            // Return gracefully if migration not yet applied
        }

        return $out;
    }
}

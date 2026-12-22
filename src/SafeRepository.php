<?php
declare(strict_types=1);

namespace Regus\Samples;

use mysqli;
use RuntimeException;

/**
 * Sanitized reference repository showing prepared mysqli queries,
 * explicit transactions, and bounded retry guards for transient locks.
 */
final class SafeRepository
{
    public function __construct(private readonly mysqli $db) {}

    /**
     * @param array<int, array{sku: string, qty: int}> $items
     */
    public function reserveInventory(string $orderRef, array $items): void
    {
        $maxAttempts = 3;

        for ($attempt = 1; $attempt <= $maxAttempts; $attempt++) {
            $this->db->begin_transaction();

            try {
                $auditStmt = $this->db->prepare(
                    'INSERT INTO order_audit (order_ref, status_code) VALUES (?, ?)'
                );
                if ($auditStmt === false) {
                    throw new RuntimeException('Failed to prepare order_audit insert.');
                }

                $status = 'RESERVED';
                $auditStmt->bind_param('ss', $orderRef, $status);
                $auditStmt->execute();
                $auditStmt->close();

                $stockStmt = $this->db->prepare(
                    'UPDATE inventory_items
                     SET reserved_qty = reserved_qty + ?
                     WHERE sku = ? AND (stock_qty - reserved_qty) >= ?'
                );
                if ($stockStmt === false) {
                    throw new RuntimeException('Failed to prepare inventory update.');
                }

                foreach ($items as $item) {
                    $qty = $item['qty'];
                    $sku = $item['sku'];
                    $stockStmt->bind_param('isi', $qty, $sku, $qty);
                    $stockStmt->execute();

                    if ($stockStmt->affected_rows !== 1) {
                        throw new RuntimeException("Insufficient stock or missing SKU: {$sku}");
                    }
                }

                $stockStmt->close();
                $this->db->commit();
                return;
            } catch (\Throwable $e) {
                $this->db->rollback();

                $errno = $this->db->errno;
                $isDeadlock = ($errno === 1213 || $errno === 1205);
                if (!$isDeadlock || $attempt === $maxAttempts) {
                    throw $e;
                }

                usleep($attempt * 150000);
            }
        }
    }
}

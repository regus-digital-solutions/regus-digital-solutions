<?php
declare(strict_types=1);

namespace Regus\Samples;

use mysqli;
use RuntimeException;

/**
 * Reference webhook/API sync guard demonstrating JSON validation,
 * idempotency keys, and safe retry state transitions.
 */
final class WebhookDispatcher
{
    public function __construct(private readonly mysqli $db) {}

    /**
     * @return array{accepted: bool, duplicate: bool, event_key: string}
     */
    public function recordIncomingEvent(string $rawBody, string $provider): array
    {
        $decoded = json_decode($rawBody, true, 16, JSON_THROW_ON_ERROR);
        if (!is_array($decoded) || empty($decoded['event_id'])) {
            throw new RuntimeException('Invalid webhook payload: missing event_id.');
        }

        $eventKey = hash('sha256', $provider . ':' . (string) $decoded['event_id']);
        $payloadHash = hash('sha256', $rawBody);

        $stmt = $this->db->prepare(
            'INSERT IGNORE INTO webhook_events (event_key, payload_hash, status)
             VALUES (?, ?, ?)'
        );
        if ($stmt === false) {
            throw new RuntimeException('Failed to prepare webhook_events insert.');
        }

        $status = 'PENDING';
        $stmt->bind_param('sss', $eventKey, $payloadHash, $status);
        $stmt->execute();
        $inserted = $stmt->affected_rows === 1;
        $stmt->close();

        return [
            'accepted' => true,
            'duplicate' => !$inserted,
            'event_key' => $eventKey,
        ];
    }
}

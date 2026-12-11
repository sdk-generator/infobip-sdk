<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * The status of the message(s).
 *
 * Used by:
 * - 20085a4036d67f66ebf204560d55d58a7c131c15d42c8ed9442747c488e08630.BulkStatus
 * - 287f18f04e9f129a7bc94ed3ae48e2480e2673b8fdf041ab5125fde9674634b8.BulkStatus
 * - 34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1.BulkStatus
 * - 4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611.Status
 */
enum BulkStatusEnum: string
{
    case CANCELED = 'CANCELED';
    case FAILED = 'FAILED';
    case FINISHED = 'FINISHED';
    case PAUSED = 'PAUSED';
    case PENDING = 'PENDING';
    case PROCESSING = 'PROCESSING';
}

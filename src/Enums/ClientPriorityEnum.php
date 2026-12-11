<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Client priority set on request. Must be 'HIGH', 'STANDARD' or 'LOW'.
 *
 * Used by:
 * - 34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1.ClientPriority
 * - 382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454.ClientPriority
 * - 53932f53b54839fd583eae39fe878805e79c364296f164379eb97a5f2c4b6c59.ClientPriority
 * - e2cbdd2d36d35e3e9c85bc5344135c1a087d73d9cf6c9dc8cf1c258211186c7c.ClientPriority
 */
enum ClientPriorityEnum: string
{
    case HIGH = 'HIGH';
    case LOW = 'LOW';
    case STANDARD = 'STANDARD';
}

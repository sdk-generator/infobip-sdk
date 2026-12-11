<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Blocking sensitivity applied to this configuration. Sensitivity controls how much suspicious traffic is blocked, from VERY_STRICT (the most) to CONSERVATIVE (only high-confidence fraud).
 *
 * Used by:
 * - 1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421c.BlockingConfig.Sensitivity
 * - 1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421c.Override.Sensitivity
 * - 1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421c.OverrideItemRequest.Sensitivity
 * - 1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421c.UpdateOverrideItemRequest.Sensitivity
 * - 1ed350d65e634c5446c08244298a26d3b0bb68a76782ab9246a8035f47d2421c.UpdatePlatformRequest.Sensitivity
 */
enum SensitivityEnum: string
{
    case CONSERVATIVE = 'CONSERVATIVE';
    case LOW = 'LOW';
    case NORMAL = 'NORMAL';
    case STRICT = 'STRICT';
    case VERYSTRICT = 'VERY_STRICT';
}

<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Indicates the risk status of email addresses.
 * High-risk addresses have a very high chance of bouncing and potentially damaging the sender's reputation.
 * Low-risk addresses have a very low chance of bouncing and are less likely to damage the sender's reputation.
 *
 * Used by:
 * - 45c843446703ba5f4438a6f721c629420452796de20bd3dd9adfccde3ed2ffff.ApiRisk
 * - 6a832d7980b0224fa17e623a753d9dcd3d97aedf6ae653c996ab303ad0c7f980.WhatsAppSenderQualityRating
 * - af9b8d75feb9ef8fdc8a04b912e3888bebe39d66ecc19747cc114307487c2bbc.RiskLevel
 * - f7a48ff9966e7ac9fef5292e0b74f7ccc796492cacffd985bfded901992c414b.TemplateApiResponse.Quality
 * - f9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16bea.NewTemplateQuality
 * - f9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16bea.PreviousTemplateQuality
 */
enum ApiRiskEnum: string
{
    case HIGH = 'HIGH';
    case LOW = 'LOW';
    case MEDIUM = 'MEDIUM';
    case UNKNOWN = 'UNKNOWN';
}

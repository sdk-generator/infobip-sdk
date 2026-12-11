<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Template status for this specific provider. Possible values:
 * * `PENDING`: Status indicating that the template has been submitted to the provider and is being under review.
 * * `APPROVED`: Status indicating that the template has been approved by the provider.
 * * `REJECTED`: Status indicating that the template has been rejected by the provider.
 * * `SUSPENDED`: Status indicating that the template has been suspended by the provider.
 *
 * Please note that the template must be approved by the provider before it can be used for messaging.
 *
 * Used by:
 * - c4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913.RcsProviderTemplateApiStatus
 */
enum RcsProviderTemplateApiStatusEnum: string
{
    case APPROVED = 'APPROVED';
    case PENDING = 'PENDING';
    case REJECTED = 'REJECTED';
    case SUSPENDED = 'SUSPENDED';
}

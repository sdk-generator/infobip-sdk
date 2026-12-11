<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Launch status for this specific provider. Possible values:
 * * `PENDING`: Status returned when the launch request has not yet been submitted to the provider.
 * * `IN_PROGRESS`: Status returned when the launch process with the provider has started.
 * * `COMPLETED`: Status returned when the launch process with the provider has successfully finished.
 * * `REJECTED`: Status returned when the launch process with the provider has finished unsuccessfully.
 * * `NOT_REQUESTED`: Status returned when the provider has been excluded from the launch process.
 * * `NEW`: Status returned when a new provider becomes available for launch in the market.
 *
 * Used by:
 * - c4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913.ProviderLaunchStatus
 */
enum ProviderLaunchStatusEnum: string
{
    case COMPLETED = 'COMPLETED';
    case INPROGRESS = 'IN_PROGRESS';
    case NEW_ = 'NEW';
    case NOTREQUESTED = 'NOT_REQUESTED';
    case PENDING = 'PENDING';
    case REJECTED = 'REJECTED';
}

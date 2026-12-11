<?php

declare(strict_types=1);

namespace InfobipSDK\Enums;

/**
 * Type of the person ID.
 *
 * Used by:
 * - 41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2.ContactInformationTypeV3Upsert
 */
enum ContactInformationTypeV3UpsertEnum: string
{
    case EMAIL = 'EMAIL';
    case PHONE = 'PHONE';
}

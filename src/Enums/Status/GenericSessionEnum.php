<?php

declare(strict_types=1);

namespace InfobipSDK\Enums\Status;

/**
 * Current session status.
 *
 * Used by:
 * - 8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9.GenericSession.Status
 * - eb583710b0e1739c1b6da279daf56e71bef92e0a50c90d88ff2c7fea69527204.EnrollmentWebhookRequest.Status
 * - eb583710b0e1739c1b6da279daf56e71bef92e0a50c90d88ff2c7fea69527204.ExtractionWebhookRequest.Status
 * - eb583710b0e1739c1b6da279daf56e71bef92e0a50c90d88ff2c7fea69527204.KycWebhookRequest.Status
 * - eb583710b0e1739c1b6da279daf56e71bef92e0a50c90d88ff2c7fea69527204.VerificationWebhookRequest.Status
 */
enum GenericSessionEnum: string
{
    case ACTIVE = 'ACTIVE';
    case CANCELED = 'CANCELED';
    case CREATED = 'CREATED';
    case EXPIRED = 'EXPIRED';
    case SUCCESS = 'SUCCESS';
}

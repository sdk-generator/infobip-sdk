<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RejectionReasonPayload;
use \TypedArray\TypedCollection;

final class CampaignStatusWebhookContentRejectionDetails extends TypedCollection
{
    protected RejectionReasonPayload $type;
}

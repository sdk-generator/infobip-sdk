<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CampaignStatusWebhookMessage;
use \TypedArray\TypedCollection;

final class CampaignStatusWebhookMessageArray extends TypedCollection
{
    protected CampaignStatusWebhookMessage $type;
}

<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CampaignNetworkStatusWebhookMessage;
use \TypedArray\TypedCollection;

final class CampaignNetworkStatusWebhookMessageArray extends TypedCollection
{
    protected CampaignNetworkStatusWebhookMessage $type;
}

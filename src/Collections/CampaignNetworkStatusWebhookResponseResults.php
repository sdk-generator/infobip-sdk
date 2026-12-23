<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CampaignNetworkStatusWebhookMessage;
use \TypedArray\TypedCollection;

final class CampaignNetworkStatusWebhookResponseResults extends TypedCollection
{
    protected CampaignNetworkStatusWebhookMessage $type;
}

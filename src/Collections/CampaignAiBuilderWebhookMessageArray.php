<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CampaignAiBuilderWebhookMessage;
use \TypedArray\TypedCollection;

final class CampaignAiBuilderWebhookMessageArray extends TypedCollection
{
    protected CampaignAiBuilderWebhookMessage $type;
}

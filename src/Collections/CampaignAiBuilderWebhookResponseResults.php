<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CampaignAiBuilderWebhookMessage;
use \TypedArray\TypedCollection;

final class CampaignAiBuilderWebhookResponseResults extends TypedCollection
{
    protected CampaignAiBuilderWebhookMessage $type;
}

<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CampaignAiBuilderWebhookMessage;
use \TypedArray\TypedCollection;

final class CampaignAiBuilderWebhookResponseResults extends TypedCollection
{
    protected CampaignAiBuilderWebhookMessage $type;
}

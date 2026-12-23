<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CampaignAiFeedbackWebhookMessage;
use \TypedArray\TypedCollection;

final class CampaignAiFeedbackWebhookResponseResults extends TypedCollection
{
    protected CampaignAiFeedbackWebhookMessage $type;
}

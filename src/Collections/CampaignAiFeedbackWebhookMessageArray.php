<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CampaignAiFeedbackWebhookMessage;
use \TypedArray\TypedCollection;

final class CampaignAiFeedbackWebhookMessageArray extends TypedCollection
{
    protected CampaignAiFeedbackWebhookMessage $type;
}

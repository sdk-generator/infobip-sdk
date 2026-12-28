<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BrandAuthUpdateWebhookMessageArray;
use \SDKRuntime\Models\DTO;

final class BrandAuthUpdateWebhookResponse extends DTO
{
    public BrandAuthUpdateWebhookMessageArray $results;
}

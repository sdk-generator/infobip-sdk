<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BrandAuthUpdateWebhookResponseResults;
use \SDKRuntime\Models\DTO;

final class BrandAuthUpdateWebhookResponse extends DTO
{
    public BrandAuthUpdateWebhookResponseResults $results;
}

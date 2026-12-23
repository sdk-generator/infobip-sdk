<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\BrandAuthUpdateWebhookContentBrandAuthUpdate;
use \SDKRuntime\Models\DTO;

final class BrandAuthUpdateWebhookContent extends DTO
{
    public BrandAuthUpdateWebhookContentBrandAuthUpdate $brandAuthUpdate;

    public string $brandId;
}

<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\BrandAuthUpdate;
use \SDKRuntime\Models\DTO;

final class BrandAuthUpdateWebhookContent extends DTO
{
    public BrandAuthUpdate $brandAuthUpdate;

    public string $brandId;
}

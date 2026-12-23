<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\BrandAuthUpdate;
use \SDKRuntime\Models\DTO;

final class BrandAuthUpdateWebhookContent extends DTO
{
    public BrandAuthUpdate $brandAuthUpdate;

    public string $brandId;
}

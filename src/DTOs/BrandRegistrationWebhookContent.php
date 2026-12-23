<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\WebhookBrandRegistrationStatus;
use \SDKRuntime\Models\DTO;

final class BrandRegistrationWebhookContent extends DTO
{
    public string $brandId;

    public WebhookBrandRegistrationStatus $brandStatus;

    public Strings $rejectionReasons;
}

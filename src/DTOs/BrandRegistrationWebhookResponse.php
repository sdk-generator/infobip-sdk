<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BrandRegistrationWebhookMessageArray;
use \SDKRuntime\Models\DTO;

final class BrandRegistrationWebhookResponse extends DTO
{
    public BrandRegistrationWebhookMessageArray $results;
}

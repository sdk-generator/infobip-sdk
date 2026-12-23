<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BrandRegistrationWebhookResponseResults;
use \SDKRuntime\Models\DTO;

final class BrandRegistrationWebhookResponse extends DTO
{
    public BrandRegistrationWebhookResponseResults $results;
}

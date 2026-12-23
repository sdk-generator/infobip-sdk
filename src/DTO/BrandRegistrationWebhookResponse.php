<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\BrandRegistrationWebhookResponseResults;
use \SDKRuntime\Models\DTO;

final class BrandRegistrationWebhookResponse extends DTO
{
    public BrandRegistrationWebhookResponseResults $results;
}

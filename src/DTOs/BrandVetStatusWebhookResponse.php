<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\BrandVetStatusWebhookResponseResults;
use \SDKRuntime\Models\DTO;

final class BrandVetStatusWebhookResponse extends DTO
{
    public BrandVetStatusWebhookResponseResults $results;
}

<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454DefaultSmsFailover extends DTO
{
    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454RegionalOptions $regional;

    public string $sender;

    #[Required]
    public string $text;

    public N382231ebb2fc250c93965563ed41f4ba8228460e52f6052a582e69b931876454ValidityPeriod $validityPeriod;
}

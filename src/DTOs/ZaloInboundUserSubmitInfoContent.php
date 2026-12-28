<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ZaloInboundContentType;
use \SDKRuntime\Models\DTO;

final class ZaloInboundUserSubmitInfoContent extends DTO
{
    public ZaloInboundContentType $type;

    public string $address;

    public string $city;

    public string $district;

    public string $name;

    public string $phone;

    public string $ward;
}

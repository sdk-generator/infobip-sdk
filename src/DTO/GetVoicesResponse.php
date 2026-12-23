<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\GetVoicesResponseVoices;
use \SDKRuntime\Models\DTO;

final class GetVoicesResponse extends DTO
{
    public GetVoicesResponseVoices $voices;
}

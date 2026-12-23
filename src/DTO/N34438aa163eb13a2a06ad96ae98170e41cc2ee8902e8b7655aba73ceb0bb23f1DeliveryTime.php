<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1DeliveryTime extends DTO
{
    #[Required, Format('int32'), Range(min: 0, max: 23)]
    public int $hour;

    #[Required, Format('int32'), Range(min: 0, max: 59)]
    public int $minute;
}

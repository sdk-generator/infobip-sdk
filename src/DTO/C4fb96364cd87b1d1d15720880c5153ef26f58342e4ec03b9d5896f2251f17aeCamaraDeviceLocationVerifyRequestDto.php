<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraDeviceLocationVerifyRequestDto extends DTO
{
    #[Required, Format('int32'), Range(min: 2, max: 200)]
    public int $accuracy;

    #[Required, Range(min: -90, max: 90)]
    public float $latitude;

    #[Required, Range(min: -180, max: 180)]
    public float $longitude;

    #[Required]
    public C4fb96364cd87b1d1d15720880c5153ef26f58342e4ec03b9d5896f2251f17aeCamaraUserEquipmentIdentifierDto $ueId;

    #[Format('int32'), Range(min: 0, max: 65535)]
    public int $uePort;
}

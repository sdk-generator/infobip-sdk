<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class CamaraDeviceLocationVerifyRequestDto extends DTO
{
    #[Required, Format('int32'), Range(min: 2, max: 200)]
    public int $accuracy;

    #[Required, Range(min: -90, max: 90)]
    public float $latitude;

    #[Required, Range(min: -180, max: 180)]
    public float $longitude;

    #[Required]
    public CamaraUserEquipmentIdentifierDto $ueId;

    #[Format('int32'), Range(min: 0, max: 65535)]
    public int $uePort;
}

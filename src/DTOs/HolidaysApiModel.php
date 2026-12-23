<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class HolidaysApiModel extends DTO
{
    public bool $enabled;

    public string $endDate;

    #[ResponseOnly]
    public string $id;

    #[Required, Length(min: 1)]
    public string $name;

    public string $startDate;
}

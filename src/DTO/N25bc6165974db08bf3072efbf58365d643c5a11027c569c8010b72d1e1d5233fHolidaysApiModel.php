<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, ResponseOnly};
use \SDKRuntime\Models\DTO;

final class N25bc6165974db08bf3072efbf58365d643c5a11027c569c8010b72d1e1d5233fHolidaysApiModel extends DTO
{
    public bool $enabled;

    public string $endDate;

    #[ResponseOnly]
    public string $id;

    #[Required, Length(min: 1)]
    public string $name;

    public string $startDate;
}

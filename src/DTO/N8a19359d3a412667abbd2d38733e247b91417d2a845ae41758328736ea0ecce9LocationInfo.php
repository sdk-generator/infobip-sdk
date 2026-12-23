<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N8a19359d3a412667abbd2d38733e247b91417d2a845ae41758328736ea0ecce9LocationInfo extends DTO
{
    #[Required]
    public string $country;

    public string $language;
}

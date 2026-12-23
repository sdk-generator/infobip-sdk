<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cInteractionFactApiResponse extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $name;

    #[Required]
    public string $value;
}

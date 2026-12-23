<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cApiFactValueType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cFactApiResponse extends DTO
{
    #[Required]
    public string $createdAt;

    #[Required]
    public string $description;

    #[Required]
    public string $id;

    #[Required]
    public string $name;

    #[Required]
    public string $updatedAt;

    #[Required]
    public N284df221d4ea79ba964b452422482b56ed35030dc947e42a2c1842f66361972cApiFactValueType $valueType;
}

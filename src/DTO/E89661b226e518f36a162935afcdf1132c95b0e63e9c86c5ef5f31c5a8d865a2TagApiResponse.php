<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class E89661b226e518f36a162935afcdf1132c95b0e63e9c86c5ef5f31c5a8d865a2TagApiResponse extends DTO
{
    #[ResponseOnly]
    public string $createdAt;

    #[ResponseOnly]
    public string $id;

    public string $name;

    #[ResponseOnly]
    public string $updatedAt;
}

<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Attributes\{Required, Schema};
use \SDKRuntime\Models\DTO;

#[Schema('{"properties":{"destinations":{"uniqueItems":true}}}')]
final class Person extends DTO
{
    #[Required]
    public Strings $destinations;

    public int $personId;
}

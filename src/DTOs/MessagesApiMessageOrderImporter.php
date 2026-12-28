<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Models\DTO;

final class MessagesApiMessageOrderImporter extends DTO
{
    public MessagesApiMessageOrderImporterAddress $address;

    public string $name;

    public string $originCountry;
}

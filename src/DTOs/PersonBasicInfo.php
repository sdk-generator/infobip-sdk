<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Models\DTO;

final class PersonBasicInfo extends DTO
{
    public Strings $email;

    public string $externalId;

    public string $firstName;

    public string $id;

    public string $lastName;

    public Strings $phone;
}

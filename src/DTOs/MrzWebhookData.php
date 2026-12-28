<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Models\DTO;

final class MrzWebhookData extends DTO
{
    public string $birthDate;

    public string $country;

    public string $documentNumber;

    public string $expiryDate;

    public string $name;

    public string $nationality;

    public Strings $optionalData;

    public string $personalNumber;

    public string $sex;

    public string $surname;

    public string $type;
}

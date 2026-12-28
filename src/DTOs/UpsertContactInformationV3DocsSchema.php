<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ContactInformationTypeV3Upsert;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class UpsertContactInformationV3DocsSchema extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $identifier;

    public bool $primary;

    #[Length(min: 0, max: 255)]
    public string $sender;

    public ContactInformationTypeV3Upsert $type;
}

<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611EventType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611ParticipantRoleChangedEvent extends DTO
{
    public string $bulkId;

    #[Length(max: 128)]
    public string $callId;

    public string $callsConfigurationId;

    #[Length(max: 128)]
    public string $conferenceId;

    #[Length(max: 128)]
    public string $dialogId;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611Platform $platform;

    public string $timestamp;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611EventType $type;

    public N4b6d991c2661465a70fbabb20a534b0a2c34b3dc4776665474af60f3d1cc5273ParticipantProperties $properties;
}

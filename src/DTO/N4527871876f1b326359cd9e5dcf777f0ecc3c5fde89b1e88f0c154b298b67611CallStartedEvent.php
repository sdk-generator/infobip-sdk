<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611EventType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CallStartedEvent extends DTO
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

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611CallProperties $properties;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611RetryProperties $retryProperties;
}

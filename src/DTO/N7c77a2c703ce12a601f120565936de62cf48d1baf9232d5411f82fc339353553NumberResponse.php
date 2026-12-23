<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberResponseCapabilities, Strings
};
use \InfobipSDK\Enums\{
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberType,
    N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ReservationStatus
};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberResponse extends DTO
{
    public bool $additionalSetupRequired;

    #[Length(min: 0, max: 255)]
    public string $applicationId;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberResponseCapabilities $capabilities;

    public string $country;

    public string $countryName;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553EditPermissions $editPermissions;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    public Strings $keywords;

    public string $network;

    public string $note;

    public string $number;

    public string $numberKey;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberPrice $price;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553ReservationStatus $reservationStatus;

    public bool $shared;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553NumberType $type;

    public N7c77a2c703ce12a601f120565936de62cf48d1baf9232d5411f82fc339353553VoiceSetup $voiceSetup;
}

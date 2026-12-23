<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{NumberResponseCapabilities, Strings};
use \InfobipSDK\Enums\{NumberType2, ReservationStatus};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class NumberResponse extends DTO
{
    public bool $additionalSetupRequired;

    #[Length(min: 0, max: 255)]
    public string $applicationId;

    public NumberResponseCapabilities $capabilities;

    public string $country;

    public string $countryName;

    public EditPermissions $editPermissions;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    public Strings $keywords;

    public string $network;

    public string $note;

    public string $number;

    public string $numberKey;

    public NumberPrice $price;

    public ReservationStatus $reservationStatus;

    public bool $shared;

    public NumberType2 $type;

    public VoiceSetup $voiceSetup;
}

<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcConferenceParticipants;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcConference extends DTO
{
    public string $callsConfigurationId;

    #[Length(max: 128)]
    public string $id;

    public string $name;

    public C18e27d419b307552daa9403b0085ee796da1a5e57e2a4e6fb73f406471574fcConferenceParticipants $participants;

    public N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611Platform $platform;
}

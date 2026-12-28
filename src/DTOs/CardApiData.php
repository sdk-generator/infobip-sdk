<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CardApiData\Buttons;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class CardApiData extends DTO
{
    #[Required]
    public BodyApiData $body;

    #[Required, Length(min: 1, max: 2)]
    public Buttons $buttons;

    #[Discriminator('format', ['DOCUMENT' => DocumentHeaderApiData::class, 'GIF' => GifHeaderApiData::class, 'IMAGE' => ImageHeaderApiData::class, 'LOCATION' => LocationHeaderApiData::class, 'TEXT' => TextHeaderApiData::class, 'VIDEO' => VideoHeaderApiData::class]), Required]
    public DocumentHeaderApiData|GifHeaderApiData|ImageHeaderApiData|LocationHeaderApiData|TextHeaderApiData|VideoHeaderApiData $header;
}

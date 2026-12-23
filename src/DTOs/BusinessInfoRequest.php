<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Enums\BusinessVertical;
use \SDKRuntime\Attributes\{Items, Length, Pattern};
use \SDKRuntime\Models\DTO;

final class BusinessInfoRequest extends DTO
{
    #[Length(min: 0, max: 130)]
    public string $about;

    #[Length(min: 0, max: 256)]
    public string $address;

    #[Length(min: 0, max: 512)]
    public string $description;

    #[Length(min: 0, max: 128)]
    public string $email;

    #[Pattern(''), Length(min: 0, max: 2048)]
    public string $logoUrl;

    public BusinessVertical $vertical;

    #[Items(min: 0, max: 2)]
    public Strings $websites;
}

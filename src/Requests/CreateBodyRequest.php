<?php

declare(strict_types=1);

namespace InfobipSDK\Requests;

final class CreateBodyRequest extends \SDKGenerator\Runtime\DTO
{
    /**
     * List of people.
     */
    public \InfobipSDK\Collections\A8ed60f1ed4abc0dfe4d5460edd3205f89585f2cd4b436e4d83a1231d28c264c\IamPersonV2Array $people;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'people' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->people = new \InfobipSDK\Collections\A8ed60f1ed4abc0dfe4d5460edd3205f89585f2cd4b436e4d83a1231d28c264c\IamPersonV2Array(\SDKGenerator\Runtime\Hydrator::models($value, \InfobipSDK\DTOs\A8ed60f1ed4abc0dfe4d5460edd3205f89585f2cd4b436e4d83a1231d28c264c\IamPersonV2::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N4527871876f1b326359cd9e5dcf777f0ecc3c5fde89b1e88f0c154b298b67611;

/**
 * SbcHosts
 *
 * Infobip SBC (Session Border Controller) hosts.
 */
final class SbcHosts extends \SDKGenerator\Runtime\DTO
{
    public \TypedArray\StringArray $backup;
    public \TypedArray\StringArray $primary;
    public \TypedArray\StringArray $subnets;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'backup' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->backup = $list : parent::assignMember($name, $value),
            'primary' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->primary = $list : parent::assignMember($name, $value),
            'subnets' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->subnets = $list : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

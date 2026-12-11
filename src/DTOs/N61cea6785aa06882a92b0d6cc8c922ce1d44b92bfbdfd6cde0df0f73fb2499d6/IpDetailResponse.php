<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6;

/**
 * IpDetailResponse
 */
final class IpDetailResponse extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'id',
        'ip',
        'ipAddresses',
        'pools',
    ];

    protected const array VALIDATION = [
        'ipAddresses' => [
            'minItems' => 1,
            'uniqueItems' => true,
        ],
        'pools' => [
            'minItems' => 0,
            'uniqueItems' => true,
        ],
    ];

    /**
     * Dedicated IP identifier.
     */
    public string $id;
    /**
     * Dedicated IP address.
     *
     * @deprecated
     */
    public string $ip;
    /**
     * List of IP addresses that are paired together.
     */
    public \TypedArray\StringArray $ipAddresses {
        set {
            $this->assigning('ipAddresses', $value);
            $this->ipAddresses = $value;
        }
    }
    /**
     * IP pools which have assigned the provided dedicated IP.
     */
    public \InfobipSDK\Collections\N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6\IpPoolResponseArray $pools {
        set {
            $this->assigning('pools', $value);
            $this->pools = $value;
        }
    }

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'id' => is_string($value) ? $this->id = $value : parent::assignMember($name, $value),
            'ip' => is_string($value) ? $this->ip = $value : parent::assignMember($name, $value),
            'ipAddresses' => ($list = \SDKGenerator\Runtime\Hydrator::scalars($value, \TypedArray\StringArray::class, 'string')) !== null ? $this->ipAddresses = $list : parent::assignMember($name, $value),
            'pools' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->pools = new \InfobipSDK\Collections\N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6\IpPoolResponseArray(\SDKGenerator\Runtime\Hydrator::models($value, \InfobipSDK\DTOs\N61cea6785aa06882a92b0d6cc8c922ce1d44b92bfbdfd6cde0df0f73fb2499d6\IpPoolResponse::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

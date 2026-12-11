<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\N1e938b22275568ebc747d21724b50c9be18ff5770eb33c37b76fda4633c14bde;

/**
 * RouteStatusRequest
 *
 * Route status request object.
 */
final class RouteStatusRequest extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'routeStatus',
    ];

    public \InfobipSDK\Enums\RouteStatusEnum $routeStatus;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'routeStatus' => is_string($value) ? $this->routeStatus = \InfobipSDK\Enums\RouteStatusEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

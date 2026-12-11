<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\Api;

/**
 * ApiError
 */
final class Error extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'action',
        'description',
        'errorCode',
        'resources',
        'violations',
    ];

    protected const array VALIDATION = [
        'action' => [
            'minLength' => 1,
        ],
        'description' => [
            'minLength' => 1,
        ],
        'errorCode' => [
            'minLength' => 1,
        ],
    ];

    /**
     * An action that should be taken to recover from the error.
     */
    public string $action {
        set {
            $this->assigning('action', $value);
            $this->action = $value;
        }
    }
    /**
     * A detailed description of an error.
     */
    public string $description {
        set {
            $this->assigning('description', $value);
            $this->description = $value;
        }
    }
    /**
     * An error code uniquely identifying the error case.
     */
    public string $errorCode {
        set {
            $this->assigning('errorCode', $value);
            $this->errorCode = $value;
        }
    }
    /**
     * List of available resources to recover from the error.
     */
    public \InfobipSDK\Collections\Api\ErrorResourceArray $resources;
    /**
     * List of violations that caused the error.
     */
    public \InfobipSDK\Collections\Api\ErrorViolationArray $violations;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'action' => is_string($value) ? $this->action = $value : parent::assignMember($name, $value),
            'description' => is_string($value) ? $this->description = $value : parent::assignMember($name, $value),
            'errorCode' => is_string($value) ? $this->errorCode = $value : parent::assignMember($name, $value),
            'resources' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->resources = new \InfobipSDK\Collections\Api\ErrorResourceArray(\SDKGenerator\Runtime\Hydrator::models($value, \InfobipSDK\DTOs\Api\ErrorResource::class)) : parent::assignMember($name, $value),
            'violations' => is_array($value) && array_is_list($value) && array_all($value, static fn (mixed $item): bool => $item instanceof \stdClass) ? $this->violations = new \InfobipSDK\Collections\Api\ErrorViolationArray(\SDKGenerator\Runtime\Hydrator::models($value, \InfobipSDK\DTOs\Api\ErrorViolation::class)) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

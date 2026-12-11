<?php

declare(strict_types=1);

namespace InfobipSDK\DTOs\Eb9826dda36bfa834ba8eec2d30e3749cbed4dee9bcabc5eb783ccaddacf60a3;

/**
 * PublicReputationDetail
 *
 * Last known reputation metrics.
 */
final class PublicReputationDetail extends \SDKGenerator\Runtime\DTO
{
    public const array REQUIRED_FIELDS = [
        'flagStatus',
    ];

    /**
     * Do recipients answer calls from this number?
     */
    public \InfobipSDK\Enums\DesirabilityMetricEnum $desirabilityMetric;
    /**
     * Do recipients stay on the line?
     */
    public \InfobipSDK\Enums\DesirabilityMetricEnum $engagementMetric;
    /**
     * Category of spam flag (e.g. Telemarketer, Survey).
     * Example: "Telemarketer"
     */
    public string $flagCategory;
    public \InfobipSDK\Enums\PublicHiyaFlagStatusEnum $flagStatus;
    /**
     * Is the number well-established or fresh/new?
     */
    public \InfobipSDK\Enums\DesirabilityMetricEnum $maturityMetric;
    /**
     * Do recipients block or report the caller?
     */
    public \InfobipSDK\Enums\DesirabilityMetricEnum $reactionMetric;

    protected function assignMember(string $name, mixed $value): void
    {
        match ($name) {
            'desirabilityMetric' => is_string($value) ? $this->desirabilityMetric = \InfobipSDK\Enums\DesirabilityMetricEnum::from($value) : parent::assignMember($name, $value),
            'engagementMetric' => is_string($value) ? $this->engagementMetric = \InfobipSDK\Enums\DesirabilityMetricEnum::from($value) : parent::assignMember($name, $value),
            'flagCategory' => is_string($value) ? $this->flagCategory = $value : parent::assignMember($name, $value),
            'flagStatus' => is_string($value) ? $this->flagStatus = \InfobipSDK\Enums\PublicHiyaFlagStatusEnum::from($value) : parent::assignMember($name, $value),
            'maturityMetric' => is_string($value) ? $this->maturityMetric = \InfobipSDK\Enums\DesirabilityMetricEnum::from($value) : parent::assignMember($name, $value),
            'reactionMetric' => is_string($value) ? $this->reactionMetric = \InfobipSDK\Enums\DesirabilityMetricEnum::from($value) : parent::assignMember($name, $value),
            default => parent::assignMember($name, $value),
        };
    }
}

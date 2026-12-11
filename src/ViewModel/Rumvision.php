<?php declare(strict_types=1);
/**
 * Copyright © Elgentos. All rights reserved.
 * https://elgentos.nl
 */

namespace Elgentos\Rumvision\ViewModel;

use Elgentos\Rumvision\Api\ConfigurationInterface;
use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class Rumvision implements ArgumentInterface
{
    public function __construct(
        private ConfigurationInterface $configuration,
        private HttpRequest $request
    ) {}

    public function shouldIncludeScript(): bool
    {
        $isEnabled = $this->configuration
                ->isEnabled();
        $trackingId = $this->configuration
                ->getTrackingId();

        return $isEnabled && $trackingId;
    }

    public function getTrackingId() :string
    {
        $trackingId = $this->configuration->getTrackingId();
        return str_starts_with($trackingId, 'RUM-') ? $trackingId : sprintf('RUM-%s', $trackingId);
    }

    public function getHostName() :string
    {
        return $this->configuration
                ->getHostName();
    }

    public function getSamplingRate() :int
    {
        return $this->configuration->getSamplingRate();
    }

    public function getExcludedBotPatterns() :array
    {
        $patterns = $this->configuration->getExcludedBotPatterns();

        if (empty($patterns)) {
            return [];
        }

        return array_filter(array_map('trim', explode("\n", $patterns)));
    }

    // The pre-check runs eval(), which a CSP without 'unsafe-eval' blocks, so it is left out of the output.
    public function shouldRunPrecheck() :bool
    {
        $mode = $this->configuration->getPrecheckMode();

        if ($mode === ConfigurationInterface::PRECHECK_MODE_DISABLED) {
            return false;
        }

        if ($mode === ConfigurationInterface::PRECHECK_MODE_SKIP_ACTIONS) {
            return !\in_array($this->request->getFullActionName(), $this->getPrecheckSkipActions(), true);
        }

        return true;
    }

    public function getPrecheckSkipActions() :array
    {
        $actions = $this->configuration->getPrecheckSkipActions();

        if (empty($actions)) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode("\n", $actions))));
    }
}

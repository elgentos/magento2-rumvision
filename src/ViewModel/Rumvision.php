<?php declare(strict_types=1);
/**
 * Copyright © Elgentos. All rights reserved.
 * https://elgentos.nl
 */

namespace Elgentos\Rumvision\ViewModel;

use Elgentos\Rumvision\Api\ConfigurationInterface;
use Elgentos\Rumvision\Model\Config\Source\UrlPrecheck;
use Magento\Framework\App\Request\Http;
use Magento\Framework\View\Element\Block\ArgumentInterface;

class Rumvision implements ArgumentInterface
{
    public function __construct(
        private ConfigurationInterface $configuration,
        private Http $request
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

    public function shouldIncludeUrlPrecheck(): bool
    {
        $mode = $this->configuration->getUrlPrecheck();
        if ($mode === UrlPrecheck::DISABLED) {
            return false;
        }

        if ($mode === UrlPrecheck::SELECTED) {
            $actions = array_filter(array_map('trim', preg_split('/\R/', $this->configuration->getSkipPrecheckOn())));
            return !in_array($this->request->getFullActionName(), $actions, true);
        }

        return true;
    }
}

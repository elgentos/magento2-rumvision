<?php declare(strict_types=1);

namespace Elgentos\Rumvision\Test\Unit\Model;

use Elgentos\Rumvision\Api\ConfigurationInterface;
use Elgentos\Rumvision\Model\Config;
use Magento\Framework\App\Config\ScopeConfigInterface;
use Magento\Framework\App\State;
use Magento\Store\Api\Data\StoreInterface;
use Magento\Store\Model\StoreManagerInterface;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class ConfigTest extends TestCase
{
    public static function precheckModeProvider(): array
    {
        return [
            'enabled' => ['enabled', ConfigurationInterface::PRECHECK_MODE_ENABLED],
            'disabled' => ['disabled', ConfigurationInterface::PRECHECK_MODE_DISABLED],
            'skip actions' => ['skip_actions', ConfigurationInterface::PRECHECK_MODE_SKIP_ACTIONS],
            'not configured falls back to enabled' => [null, ConfigurationInterface::PRECHECK_MODE_ENABLED],
            'unknown value falls back to enabled' => ['foo', ConfigurationInterface::PRECHECK_MODE_ENABLED],
        ];
    }

    #[DataProvider('precheckModeProvider')]
    public function testGetPrecheckMode(?string $configured, string $expected): void
    {
        $scopeConfig = $this->createStub(ScopeConfigInterface::class);
        $scopeConfig->method('getValue')->willReturn($configured);

        $store = $this->createStub(StoreInterface::class);
        $store->method('getId')->willReturn(1);
        $storeManager = $this->createStub(StoreManagerInterface::class);
        $storeManager->method('getStore')->willReturn($store);

        $config = new Config($scopeConfig, $storeManager, $this->createStub(State::class));

        $this->assertSame($expected, $config->getPrecheckMode());
    }
}

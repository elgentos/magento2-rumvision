<?php declare(strict_types=1);

namespace Elgentos\Rumvision\Test\Unit\ViewModel;

use Elgentos\Rumvision\Api\ConfigurationInterface;
use Elgentos\Rumvision\ViewModel\Rumvision;
use Magento\Framework\App\Request\Http as HttpRequest;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class RumvisionTest extends TestCase
{
    public static function precheckProvider(): array
    {
        return [
            'enabled runs everywhere' => [
                ConfigurationInterface::PRECHECK_MODE_ENABLED,
                '',
                'checkout_index_index',
                true,
            ],
            'disabled never runs' => [ConfigurationInterface::PRECHECK_MODE_DISABLED, '', 'cms_index_index', false],
            'skipped on listed action' => [
                ConfigurationInterface::PRECHECK_MODE_SKIP_ACTIONS,
                "checkout_index_index\n customer_account_index \n",
                'customer_account_index',
                false,
            ],
            'runs on unlisted action' => [
                ConfigurationInterface::PRECHECK_MODE_SKIP_ACTIONS,
                'checkout_index_index',
                'catalog_product_view',
                true,
            ],
            'empty skip list runs everywhere' => [
                ConfigurationInterface::PRECHECK_MODE_SKIP_ACTIONS,
                '',
                'checkout_index_index',
                true,
            ],
        ];
    }

    #[DataProvider('precheckProvider')]
    public function testShouldRunPrecheck(string $mode, string $skipActions, string $action, bool $expected): void
    {
        $configuration = $this->createStub(ConfigurationInterface::class);
        $configuration->method('getPrecheckMode')->willReturn($mode);
        $configuration->method('getPrecheckSkipActions')->willReturn($skipActions);

        $request = $this->createStub(HttpRequest::class);
        $request->method('getFullActionName')->willReturn($action);

        $viewModel = new Rumvision($configuration, $request);

        $this->assertSame($expected, $viewModel->shouldRunPrecheck());
    }
}

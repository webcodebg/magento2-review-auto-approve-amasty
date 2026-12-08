<?php
/**
 * @package   Webcode_ReviewAutoApproveAmasty
 * @copyright Copyright © 2026 Webcode (https://webcode.bg/)
 * @license   https://opensource.org/licenses/OSL-3.0 Open Software License (OSL 3.0)
 */
declare(strict_types=1);

namespace Webcode\ReviewAutoApproveAmasty\Test\Unit\Plugin;

use Magento\Framework\App\State;
use Magento\Framework\ObjectManagerInterface;
use Magento\Review\Model\Review;
use PHPUnit\Framework\TestCase;
use Webcode\ReviewAutoApproveAmasty\Plugin\ApprovalActionsPlugin;

/**
 * Amasty's approval actions (the coupon) run on approvals outside the admin, once.
 */
class ApprovalActionsPluginTest extends TestCase
{
    protected function setUp(): void
    {
        if (!class_exists(ApprovalActionsPlugin::AMASTY_APPROVAL_ACTIONS)) {
            // Amasty is a paid extension and is not installed in CI: stand in for its plugin class.
            class_alias(AmastyApprovalActionsDouble::class, ApprovalActionsPlugin::AMASTY_APPROVAL_ACTIONS);
        }
    }

    private function calls(string $area, int $status): int
    {
        $state = $this->createStub(State::class);
        $state->method('getAreaCode')->willReturn($area);

        $amasty = new AmastyApprovalActionsDouble();
        $objectManager = $this->createMock(ObjectManagerInterface::class);
        $objectManager->method('get')->with(ApprovalActionsPlugin::AMASTY_APPROVAL_ACTIONS)->willReturn($amasty);

        $review = $this->getMockBuilder(Review::class)->disableOriginalConstructor()->onlyMethods([])->getMock();
        $review->setStatusId($status);

        self::assertSame('r', (new ApprovalActionsPlugin($state, $objectManager))->afterAggregate($review, 'r'));

        return $amasty->calls;
    }

    public function testApprovedOnTheSiteRunsAmastyActions(): void
    {
        self::assertSame(1, $this->calls('frontend', Review::STATUS_APPROVED));
        self::assertSame(1, $this->calls('webapi_rest', Review::STATUS_APPROVED));
    }

    public function testAdminIsLeftToAmastyItself(): void
    {
        self::assertSame(0, $this->calls('adminhtml', Review::STATUS_APPROVED));
    }

    public function testPendingReviewRunsNothing(): void
    {
        self::assertSame(0, $this->calls('frontend', Review::STATUS_PENDING));
    }
}

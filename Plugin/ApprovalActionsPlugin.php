<?php
/**
 * @package   Webcode_ReviewAutoApproveAmasty
 * @copyright Copyright © 2026 Webcode (https://webcode.bg/)
 * @license   https://opensource.org/licenses/OSL-3.0 Open Software License (OSL 3.0)
 */
declare(strict_types=1);

namespace Webcode\ReviewAutoApproveAmasty\Plugin;

use Amasty\AdvancedReview\Plugin\Review\Model\Adminhtml\Review as AmastyApprovalActions;
use Magento\Framework\App\Area;
use Magento\Framework\App\State;
use Magento\Framework\Exception\LocalizedException;
use Magento\Framework\ObjectManagerInterface;
use Magento\Review\Model\Review;

/**
 * What Amasty does when a review becomes approved happens on every approval, not only in the admin.
 *
 * Amasty hooks its approval actions (the review coupon e-mail) on Review::aggregate() in the
 * adminhtml area only, so a review approved anywhere else (auto-approve on the storefront, API, CLI,
 * cron) would get nothing. Outside the admin the same Amasty plugin is run here, with its own checks
 * unchanged: the review is approved and its status just changed, coupons are on, and the product was
 * in the reminder sent to that e-mail. In the admin Amasty's own plugin runs, so nothing is sent
 * twice.
 *
 * Amasty's class is fetched only when it is needed, not injected: Amasty Advanced Review is a paid
 * extension, so it is only suggested, and a constructor type it cannot resolve would break
 * setup:di:compile wherever it is missing.
 */
class ApprovalActionsPlugin
{
    /** Referenced by name only: `::class` does not load the class, so this works without Amasty. */
    public const AMASTY_APPROVAL_ACTIONS = AmastyApprovalActions::class;

    public function __construct(
        private readonly State $appState,
        private readonly ObjectManagerInterface $objectManager
    ) {
    }

    public function afterAggregate(Review $subject, mixed $result): mixed
    {
        try {
            $area = $this->appState->getAreaCode();
        } catch (LocalizedException) {
            return $result;
        }

        if ($area !== Area::AREA_ADMINHTML && $subject->isApproved()
            && class_exists(self::AMASTY_APPROVAL_ACTIONS)) {
            $this->objectManager->get(self::AMASTY_APPROVAL_ACTIONS)->afterAggregate($subject, $result);
        }

        return $result;
    }
}

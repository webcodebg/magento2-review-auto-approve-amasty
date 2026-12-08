<?php
/**
 * @package   Webcode_ReviewAutoApproveAmasty
 * @copyright Copyright © 2026 Webcode (https://webcode.bg/)
 * @license   https://opensource.org/licenses/OSL-3.0 Open Software License (OSL 3.0)
 */
declare(strict_types=1);

namespace Webcode\ReviewAutoApproveAmasty\Test\Unit\Plugin;

use Magento\Review\Model\Review;

/**
 * Stands in for Amasty's approval-actions plugin (Amasty is paid and not installed in CI): counts the calls.
 */
class AmastyApprovalActionsDouble
{
    /**
     * @var int
     */
    public int $calls = 0;

    /**
     * Same signature as Amasty's plugin method.
     *
     * @param Review $subject
     * @param mixed $result
     * @return mixed
     */
    public function afterAggregate(Review $subject, mixed $result): mixed
    {
        $this->calls++;

        return $result;
    }
}

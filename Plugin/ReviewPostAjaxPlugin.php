<?php
/**
 * @package   Webcode_ReviewAutoApproveAmasty
 * @copyright Copyright © 2026 Webcode (https://webcode.bg/)
 * @license   https://opensource.org/licenses/OSL-3.0 Open Software License (OSL 3.0)
 */
declare(strict_types=1);

namespace Webcode\ReviewAutoApproveAmasty\Plugin;

use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Review\Controller\Product\Post;
use Webcode\ReviewAutoApprove\Model\ApprovedInRequest;

/**
 * The Amasty Hyvä review form posts with fetch() and reads JSON when the response is not a redirect.
 * For an auto-approved review it gets {"errors": false, "approved": true}, so a theme override of
 * Amasty_AdvancedReviewHyva::review/form.phtml can say "published" instead of Amasty's fixed
 * "submitted for moderation" text. The stock template ignores "approved" and keeps its text.
 */
class ReviewPostAjaxPlugin
{
    public function __construct(
        private readonly ApprovedInRequest $approvedInRequest,
        private readonly JsonFactory $jsonFactory,
        private readonly HttpRequest $request
    ) {
    }

    public function afterExecute(Post $subject, mixed $result): mixed
    {
        if (!$this->approvedInRequest->isApproved() || !$this->request->isXmlHttpRequest()) {
            return $result;
        }

        return $this->jsonFactory->create()->setData(['errors' => false, 'approved' => true]);
    }
}

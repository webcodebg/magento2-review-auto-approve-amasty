<?php
/**
 * @package   Webcode_ReviewAutoApproveAmasty
 * @copyright Copyright © 2026 Webcode (https://webcode.bg/)
 * @license   https://opensource.org/licenses/OSL-3.0 Open Software License (OSL 3.0)
 */
declare(strict_types=1);

namespace Webcode\ReviewAutoApproveAmasty\Test\Unit\Plugin;

use Magento\Framework\App\Request\Http as HttpRequest;
use Magento\Framework\Controller\Result\Json;
use Magento\Framework\Controller\Result\JsonFactory;
use Magento\Review\Controller\Product\Post;
use PHPUnit\Framework\TestCase;
use Webcode\ReviewAutoApprove\Model\ApprovedInRequest;
use Webcode\ReviewAutoApproveAmasty\Plugin\ReviewPostAjaxPlugin;

/**
 * The AJAX review form gets {"approved": true} only for an auto-approved review.
 */
class ReviewPostAjaxPluginTest extends TestCase
{
    /**
     * @param array<string,bool>|null $json data set on the JSON result
     */
    private function post(bool $approved, bool $ajax, ?array &$json): mixed
    {
        $flag = new ApprovedInRequest();
        if ($approved) {
            $flag->mark();
        }

        $result = $this->createMock(Json::class);
        $result->method('setData')->willReturnCallback(function ($data) use (&$json, $result) {
            $json = $data;
            return $result;
        });
        $factory = $this->createStub(JsonFactory::class);
        $factory->method('create')->willReturn($result);

        $request = $this->createStub(HttpRequest::class);
        $request->method('isXmlHttpRequest')->willReturn($ajax);

        return (new ReviewPostAjaxPlugin($flag, $factory, $request))
            ->afterExecute($this->createStub(Post::class), 'original');
    }

    public function testApprovedAjaxReviewAnswersApproved(): void
    {
        $json = null;
        $this->post(true, true, $json);

        self::assertSame(['errors' => false, 'approved' => true], $json);
    }

    public function testPendingOrPlainPostKeepsTheResult(): void
    {
        $json = null;
        self::assertSame('original', $this->post(false, true, $json));
        self::assertSame('original', $this->post(true, false, $json));
        self::assertNull($json);
    }
}

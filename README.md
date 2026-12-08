# Webcode_ReviewAutoApproveAmasty

Amasty Advanced Review bridge for [Webcode_ReviewAutoApprove](https://github.com/webcodebg/magento2-review-auto-approve).

## How

- **The review coupon on every approval.** Amasty sends its review coupon e-mail from a plugin that runs only in the admin, so a review approved anywhere else — auto-approved on the storefront, or through the API, CLI or cron — would get no coupon. This module runs the same Amasty plugin outside the admin, with Amasty's own checks unchanged (the review has just become approved, coupons are on, the product was in the review reminder sent to that e-mail). In the admin Amasty's own plugin runs, so nothing is sent twice.
- **The Hyvä review form.** Amasty's Hyvä form posts with `fetch()`. For an auto-approved review it gets `{"errors": false, "approved": true}`, so a theme override of `Amasty_AdvancedReviewHyva::review/form.phtml` can say the review was published. The stock template ignores `approved` and keeps its own *submitted for moderation* text.
- **Guests.** Amasty's *guest e-mail* field is what Webcode_ReviewAutoApprove uses to check that a guest bought the product — turn it on in Amasty's settings if *Buyers Only* is on.

Amasty Advanced Review is a paid extension and is only *suggested*: the bridge installs without it and then does nothing.

## Installation

Webcode's free modules are installed from our own Composer repository — they are not published on Packagist.

```bash
composer config repositories.webcode composer https://repo.webcode.bg/public
composer require webcode/module-review-auto-approve-amasty
bin/magento module:enable Webcode_ReviewAutoApprove Webcode_ReviewAutoApproveAmasty
bin/magento setup:upgrade
```

## Compatibility

Magento Open Source and Mage-OS 2.4.7–2.4.9, PHP 8.3–8.5, Amasty Advanced Review 1.x.

## License

[OSL-3.0](LICENSE.txt) and [AFL-3.0](LICENSE_AFL.txt). © [Webcode](https://webcode.bg/)

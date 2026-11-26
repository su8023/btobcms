<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Support\Seo;

/**
 * KB99 任务二：站内第一块钱 —— Featured Supplier Placement（付费推荐位）落地页。
 *
 * 双闸门（不许半成品上线）：
 *  1. Setting `monetization.featured.enabled` = true
 *  2. Setting `monetization.featured.checkout_url` = LemonSqueezy/Paddle 真实付款链接
 * 任一缺失 → 404。上线前必须走飞书卡片审批（大哥拍板定价与收款账号）。
 */
class AdvertiseController extends Controller
{
    public function show()
    {
        $enabled = filter_var(
            site_setting('monetization.featured.enabled', false),
            FILTER_VALIDATE_BOOL,
        );

        $checkoutUrl = trim((string) site_setting('monetization.featured.checkout_url', ''));

        if (! $enabled || $checkoutUrl === '') {
            abort(404);
        }

        return view('pages.advertise', [
            'seo' => Seo::page('advertise'),
            'checkoutUrl' => $checkoutUrl,
            'priceLabel' => (string) site_setting('monetization.featured.price_label', '$49 / 30 days (launch rate)'),
        ]);
    }
}

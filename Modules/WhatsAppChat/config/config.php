<?php

return [
    /*
    |--------------------------------------------------------------------------
    | WhatsApp 浮动客服挂件
    |--------------------------------------------------------------------------
    |
    | enabled  总开关（模块启用且此项为 true 才注入挂件）
    | phone    国际号码纯数字，不含 + 号与空格，如 8613800138000
    | message  点击按钮后预填到 WhatsApp 输入框的开场文案
    | bubble   按钮 hover 时弹出的提示文案
    |
    */

    'enabled' => env('WHATSAPP_ENABLED', true),

    'phone' => env('WHATSAPP_NUMBER', ''),

    // 默认留空：文案走 lang/<locale>/site.php 的 whatsapp 键做 8 语本地化。
    // 这里若写死英文，plugin_setting 在 DB 值为空时会回落到本默认值，
    // 导致 8 个语种全部显示英文（2026-12-13 实测踩到）。
    'message' => env('WHATSAPP_MESSAGE', ''),

    'bubble' => env('WHATSAPP_BUBBLE', ''),
];

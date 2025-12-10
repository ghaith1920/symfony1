<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/account' => [[['_route' => 'account_index', '_controller' => 'App\\Controller\\AccountController::index'], null, null, null, false, false, null]],
        '/account/orders' => [[['_route' => 'account_orders', '_controller' => 'App\\Controller\\AccountController::orders'], null, null, null, false, false, null]],
        '/account/become-seller' => [[['_route' => 'account_become_seller', '_controller' => 'App\\Controller\\AccountController::becomeSeller'], null, ['POST' => 0], null, false, false, null]],
        '/admin' => [[['_route' => 'admin_dashboard', '_controller' => 'App\\Controller\\Admin\\DashboardController::index'], null, null, null, false, false, null]],
        '/admin/orders' => [[['_route' => 'admin_order_list', '_controller' => 'App\\Controller\\Admin\\OrderController::list'], null, null, null, false, false, null]],
        '/admin/products/approval' => [[['_route' => 'admin_product_approval', '_controller' => 'App\\Controller\\Admin\\ProductApprovalController::index'], null, null, null, false, false, null]],
        '/admin/product' => [[['_route' => 'admin_product_list', '_controller' => 'App\\Controller\\Admin\\ProductController::list'], null, null, null, false, false, null]],
        '/admin/product/new' => [[['_route' => 'admin_product_new', '_controller' => 'App\\Controller\\Admin\\ProductController::new'], null, null, null, false, false, null]],
        '/admin/vendors' => [[['_route' => 'admin_vendor_list', '_controller' => 'App\\Controller\\Admin\\VendorController::list'], null, null, null, false, false, null]],
        '/cart' => [[['_route' => 'cart_index', '_controller' => 'App\\Controller\\CartController::index'], null, null, null, false, false, null]],
        '/cart/checkout' => [[['_route' => 'cart_checkout', '_controller' => 'App\\Controller\\CartController::checkout'], null, null, null, false, false, null]],
        '/account/messages' => [[['_route' => 'account_messages', '_controller' => 'App\\Controller\\MessageController::index'], null, null, null, false, false, null]],
        '/account/messages/new' => [[['_route' => 'account_messages_new', '_controller' => 'App\\Controller\\MessageController::new'], null, null, null, false, false, null]],
        '/account/notifications' => [[['_route' => 'account_notifications', '_controller' => 'App\\Controller\\NotificationController::index'], null, null, null, false, false, null]],
        '/account/notifications/unread-count' => [[['_route' => 'account_notifications_unread_count', '_controller' => 'App\\Controller\\NotificationController::unreadCount'], null, null, null, false, false, null]],
        '/' => [[['_route' => 'home', '_controller' => 'App\\Controller\\ProductController::index'], null, null, null, false, false, null]],
        '/login' => [[['_route' => 'app_login', '_controller' => 'App\\Controller\\SecurityController::login'], null, null, null, false, false, null]],
        '/logout' => [[['_route' => 'app_logout', '_controller' => 'App\\Controller\\SecurityController::logout'], null, null, null, false, false, null]],
        '/register' => [[['_route' => 'app_register', '_controller' => 'App\\Controller\\SecurityController::register'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/a(?'
                    .'|dmin/(?'
                        .'|orders/(?'
                            .'|accept/([^/]++)(*:45)'
                            .'|reject/([^/]++)(*:67)'
                        .')'
                        .'|products/approval/(?'
                            .'|approve/([^/]++)(*:112)'
                            .'|reject/([^/]++)(*:135)'
                        .')'
                        .'|vendors/(?'
                            .'|approve/([^/]++)(*:171)'
                            .'|reject/([^/]++)(*:194)'
                        .')'
                    .')'
                    .'|ccount/(?'
                        .'|messages/(?'
                            .'|conversation/([^/]++)(*:247)'
                            .'|send/([^/]++)(*:268)'
                        .')'
                        .'|notifications/mark\\-read/([^/]++)(*:310)'
                    .')'
                .')'
                .'|/ca(?'
                    .'|rt/(?'
                        .'|add/([^/]++)(*:344)'
                        .'|remove/([^/]++)(*:367)'
                    .')'
                    .'|tegory/([^/]++)(*:391)'
                .')'
                .'|/product/([^/]++)(*:417)'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        45 => [[['_route' => 'admin_order_accept', '_controller' => 'App\\Controller\\Admin\\OrderController::accept'], ['id'], ['POST' => 0], null, false, true, null]],
        67 => [[['_route' => 'admin_order_reject', '_controller' => 'App\\Controller\\Admin\\OrderController::reject'], ['id'], ['POST' => 0], null, false, true, null]],
        112 => [[['_route' => 'admin_product_approve', '_controller' => 'App\\Controller\\Admin\\ProductApprovalController::approve'], ['id'], ['POST' => 0], null, false, true, null]],
        135 => [[['_route' => 'admin_product_reject', '_controller' => 'App\\Controller\\Admin\\ProductApprovalController::reject'], ['id'], ['POST' => 0], null, false, true, null]],
        171 => [[['_route' => 'admin_vendor_approve', '_controller' => 'App\\Controller\\Admin\\VendorController::approve'], ['id'], ['POST' => 0], null, false, true, null]],
        194 => [[['_route' => 'admin_vendor_reject', '_controller' => 'App\\Controller\\Admin\\VendorController::reject'], ['id'], ['POST' => 0], null, false, true, null]],
        247 => [[['_route' => 'account_messages_conversation', '_controller' => 'App\\Controller\\MessageController::conversation'], ['id'], null, null, false, true, null]],
        268 => [[['_route' => 'account_messages_send', '_controller' => 'App\\Controller\\MessageController::send'], ['id'], ['POST' => 0], null, false, true, null]],
        310 => [[['_route' => 'account_notifications_mark_read', '_controller' => 'App\\Controller\\NotificationController::markRead'], ['id'], ['POST' => 0], null, false, true, null]],
        344 => [[['_route' => 'cart_add', '_controller' => 'App\\Controller\\CartController::add'], ['id'], null, null, false, true, null]],
        367 => [[['_route' => 'cart_remove', '_controller' => 'App\\Controller\\CartController::remove'], ['id'], null, null, false, true, null]],
        391 => [[['_route' => 'category_show', '_controller' => 'App\\Controller\\ProductController::category'], ['slug'], null, null, false, true, null]],
        417 => [
            [['_route' => 'product_show', '_controller' => 'App\\Controller\\ProductController::show'], ['slug'], null, null, false, true, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];

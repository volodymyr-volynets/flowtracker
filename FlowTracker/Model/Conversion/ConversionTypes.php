<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\FlowTracker\FlowTracker\Model\Conversion;

use Object\Data;

class ConversionTypes extends Data
{
    public $module_code = 'FT';
    public $title = 'F/T Conversion Types';
    public $column_key = 'ft_convtype_code';
    public $column_prefix = 'ft_convtype_';
    public $orderby = ['ft_convtype_order' => SORT_ASC];
    public $columns = [
        'ft_convtype_code' => ['name' => 'Type', 'domain' => 'group_code'],
        'ft_convtype_name' => ['name' => 'Name', 'type' => 'text'],
        'ft_convtype_order' => ['name' => 'Order', 'domain' => 'order']
    ];
    public $data = [
        'FT::INIT' => ['ft_convtype_name' => 'Initialize', 'ft_convtype_order' => -32000],
        'FT::WEBSITE_VIEWS' => ['ft_convtype_name' => 'Web Views', 'ft_convtype_order' => 1000],
        'FT::LANDING_VIEWS' => ['ft_convtype_name' => 'Landing Views', 'ft_convtype_order' => 2000],
        'FT::REGISTRATION' => ['ft_convtype_name' => 'Registrations', 'ft_convtype_order' => 3000],
        'FT::LOGIN' => ['ft_convtype_name' => 'Logins', 'ft_convtype_order' => 4000],
        'FT::CHECKOUT' => ['ft_convtype_name' => 'Checkout', 'ft_convtype_order' => 5000],
        'FT::PURCHASE' => ['ft_convtype_name' => 'Purchases', 'ft_convtype_order' => 6000],
        'FT::PROMOTION' => ['ft_convtype_name' => 'Promotion', 'ft_convtype_order' => 7000],
        'FT::REFUND' => ['ft_convtype_name' => 'Refund', 'ft_convtype_order' => 8000],
        'FT::PIXEL' => ['ft_convtype_name' => 'Pixel', 'ft_convtype_order' => 9000],
        'FT::OTHER' => ['ft_convtype_name' => 'Other', 'ft_convtype_order' => PHP_INT_MAX],
    ];
}

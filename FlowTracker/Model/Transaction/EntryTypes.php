<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\FlowTracker\FlowTracker\Model\Transaction;

use Object\Data;

class EntryTypes extends Data
{
    public $module_code = 'FT';
    public $title = 'F/T Entry Types';
    public $column_key = 'ft_enttype_code';
    public $column_prefix = 'ft_enttype_';
    public $orderby = ['ft_enttype_order' => SORT_ASC];
    public $columns = [
        'ft_enttype_code' => ['name' => 'Entry Type', 'domain' => 'type_code'],
        'ft_enttype_name' => ['name' => 'Name', 'type' => 'text'],
        'ft_enttype_order' => ['name' => 'Order', 'domain' => 'order']
    ];
    public $data = [
        'PRF' => ['ft_enttype_name' => 'Profile', 'ft_enttype_order' => 1000],
        'EVT' => ['ft_enttype_name' => 'Event', 'ft_enttype_order' => 2000],
        'GRP' => ['ft_enttype_name' => 'Group', 'ft_enttype_order' => 3000],
        'PRJ' => ['ft_enttype_name' => 'Project', 'ft_enttype_order' => 4000],
        'CMP' => ['ft_enttype_name' => 'Campaign', 'ft_enttype_order' => 5000],
    ];
}

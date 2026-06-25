<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\FlowTracker\FlowTracker\Model;

use Object\Table;

class Conversions extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'FT';
    public $title = 'F/T Conversions';
    public $name = 'ft_conversions';
    public $pk = ['ft_conversion_tenant_id', 'ft_conversion_code'];
    public $tenant = true;
    public $orderby = [
        'ft_conversion_order' => SORT_ASC,
        'ft_conversion_name' => SORT_ASC,
    ];
    public $limit;
    public $column_prefix = 'ft_conversion_';
    public $columns = [
        'ft_conversion_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ft_conversion_code' => ['name' => 'Code', 'domain' => 'group_code'],
        'ft_conversion_parent_ft_conversion_code' => ['name' => 'Parent Code', 'domain' => 'group_code', 'null' => true],
        'ft_conversion_name' => ['name' => 'Name', 'domain' => 'name'],
        'ft_conversion_order' => ['name' => 'Order', 'domain' => 'order'],
        'ft_conversion_ft_convtype_code' => ['name' => 'Type', 'domain' => 'group_code', 'options_model' => '\Numbers\FlowTracker\FlowTracker\Model\Conversion\ConversionTypes'],
        'ft_conversion_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ft_conversions_pk' => ['type' => 'pk', 'columns' => ['ft_conversion_tenant_id', 'ft_conversion_code']],
        'ft_conversion_parent_ft_conversion_code_fk' => [
            'type' => 'fk',
            'columns' => ['ft_conversion_tenant_id', 'ft_conversion_parent_ft_conversion_code'],
            'foreign_model' => '\Numbers\FlowTracker\FlowTracker\Model\Conversions',
            'foreign_columns' => ['ft_conversion_tenant_id', 'ft_conversion_code']
        ],
    ];
    public $indexes = [];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = false;
    public $options_map = [
        'ft_conversion_name' => 'name',
        'ft_conversion_code' => 'name',
        'ft_conversion_parent_ft_conversion_code' => 'parent',
        'ft_conversion_inactive' => 'inactive',
    ];
    public $options_active = [
        'ft_conversion_inactive' => 0,
    ];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = false;
    public $cache_tags = [];
    public $cache_memory = false;

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}

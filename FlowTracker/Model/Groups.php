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

class Groups extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'FT';
    public $title = 'F/T Groups';
    public $name = 'ft_groups';
    public $pk = ['ft_group_tenant_id', 'ft_group_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'ft_group_';
    public $columns = [
        'ft_group_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ft_group_id' => ['name' => 'Group #', 'domain' => 'group_id_sequence'],
        'ft_group_code' => ['name' => 'Code', 'domain' => 'group_code'],
        'ft_group_name' => ['name' => 'Name', 'domain' => 'name'],
        'ft_group_organization_id' => ['name' => 'Organization #', 'domain' => 'organization_id'],
        'ft_group_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ft_groups_pk' => ['type' => 'pk', 'columns' => ['ft_group_tenant_id', 'ft_group_id']],
        'ft_group_code_un' => ['type' => 'unique', 'columns' => ['ft_group_tenant_id', 'ft_group_code']],
        'ft_group_organization_id_fk' => [
            'type' => 'fk',
            'columns' => ['ft_group_tenant_id', 'ft_group_organization_id'],
            'foreign_model' => '\Numbers\Users\Organizations\Model\Organizations',
            'foreign_columns' => ['on_organization_tenant_id', 'on_organization_id']
        ],
    ];
    public $indexes = [
        'ft_groups_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['ft_group_name', 'ft_group_code']]
    ];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        'ft_group_name' => 'name',
        'ft_group_code' => 'name',
        'ft_group_inactive' => 'inactive',
    ];
    public $options_active = [
        'ft_group_inactive' => 0,
    ];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = true;
    public $cache_tags = [];
    public $cache_memory = false;

    public $who = [
        'inserted' => true,
        'updated' => true,
    ];

    public $data_asset = [
        'classification' => 'client_confidential',
        'protection' => 2,
        'scope' => 'enterprise'
    ];
}

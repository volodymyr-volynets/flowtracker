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

class Projects extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'FT';
    public $title = 'F/T Projects';
    public $name = 'ft_projects';
    public $pk = ['ft_project_tenant_id', 'ft_project_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'ft_project_';
    public $columns = [
        'ft_project_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ft_project_id' => ['name' => 'Project #', 'domain' => 'project_id_sequence'],
        'ft_project_code' => ['name' => 'Code', 'domain' => 'group_code'],
        'ft_project_name' => ['name' => 'Name', 'domain' => 'name'],
        'ft_project_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ft_projects_pk' => ['type' => 'pk', 'columns' => ['ft_project_tenant_id', 'ft_project_id']],
        'ft_project_code_un' => ['type' => 'unique', 'columns' => ['ft_project_tenant_id', 'ft_project_code']],
    ];
    public $indexes = [
        'ft_projects_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['ft_project_name', 'ft_project_code']]
    ];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        'ft_project_name' => 'name',
        'ft_project_code' => 'name',
        'ft_project_inactive' => 'inactive',
    ];
    public $options_active = [
        'ft_project_inactive' => 0,
    ];
    public $engine = [
        'MySQLi' => 'InnoDB'
    ];

    public $cache = false;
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

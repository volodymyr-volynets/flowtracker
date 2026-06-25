<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\FlowTracker\FlowTracker\Model\Project;

use Object\Table;

class Groups extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'FT';
    public $title = 'F/T Project Groups';
    public $name = 'ft_project_groups';
    public $pk = ['ft_prjgrp_tenant_id', 'ft_prjgrp_ft_project_id', 'ft_prjgrp_ft_group_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'ft_prjgrp_';
    public $columns = [
        'ft_prjgrp_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ft_prjgrp_ft_project_id' => ['name' => 'Project #', 'domain' => 'project_id'],
        'ft_prjgrp_ft_group_id' => ['name' => 'Group #', 'domain' => 'group_id'],
        'ft_prjgrp_inactive' => ['name' => 'Inactive', 'type' => 'boolean'],
    ];
    public $constraints = [
        'ft_project_groups_pk' => ['type' => 'pk', 'columns' => ['ft_prjgrp_tenant_id', 'ft_prjgrp_ft_project_id', 'ft_prjgrp_ft_group_id']],
        'ft_prjgrp_ft_project_id_fk' => [
            'type' => 'fk',
            'columns' => ['ft_prjgrp_tenant_id', 'ft_prjgrp_ft_project_id'],
            'foreign_model' => '\Numbers\FlowTracker\FlowTracker\Model\Projects',
            'foreign_columns' => ['ft_project_tenant_id', 'ft_project_id']
        ],
        'ft_prjgrp_ft_group_id_fk' => [
            'type' => 'fk',
            'columns' => ['ft_prjgrp_tenant_id', 'ft_prjgrp_ft_group_id'],
            'foreign_model' => '\Numbers\FlowTracker\FlowTracker\Model\Groups',
            'foreign_columns' => ['ft_group_tenant_id', 'ft_group_id']
        ]
    ];
    public $history = false;
    public $audit = false;
    public $options_map = [];
    public $options_active = [];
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

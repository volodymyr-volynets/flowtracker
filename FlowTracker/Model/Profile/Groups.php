<?php

/*
 * This file is part of Numbers Framework.
 *
 * (c) Volodymyr Volynets <volodymyr.volynets@gmail.com>
 *
 * This source file is subject to the Apache 2.0 license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Numbers\FlowTracker\FlowTracker\Model\Profile;

use Object\Table;

class Groups extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'FT';
    public $title = 'F/T Profile Groups';
    public $name = 'ft_profile_groups';
    public $pk = ['ft_profgrp_tenant_id', 'ft_profgrp_ft_profile_id', 'ft_profgrp_ft_group_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'ft_profgrp_';
    public $columns = [
        'ft_profgrp_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ft_profgrp_ft_profile_id' => ['name' => 'Profile #', 'domain' => 'profile_id'],
        'ft_profgrp_ft_group_id' => ['name' => 'Group #', 'domain' => 'group_id'],
    ];
    public $constraints = [
        'ft_profile_groups_pk' => ['type' => 'pk', 'columns' => ['ft_profgrp_tenant_id', 'ft_profgrp_ft_profile_id', 'ft_profgrp_ft_group_id']],
        'ft_profgrp_ft_profile_id_fk' => [
            'type' => 'fk',
            'columns' => ['ft_profgrp_tenant_id', 'ft_profgrp_ft_profile_id'],
            'foreign_model' => '\Numbers\FlowTracker\FlowTracker\Model\Profiles',
            'foreign_columns' => ['ft_profile_tenant_id', 'ft_profile_id']
        ],
        'ft_profgrp_ft_group_id_fk' => [
            'type' => 'fk',
            'columns' => ['ft_profgrp_tenant_id', 'ft_profgrp_ft_group_id'],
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

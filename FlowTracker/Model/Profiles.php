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

class Profiles extends Table
{
    public $db_link;
    public $db_link_flag;
    public $module_code = 'FT';
    public $title = 'F/T Profiles';
    public $name = 'ft_profiles';
    public $pk = ['ft_profile_tenant_id', 'ft_profile_id'];
    public $tenant = true;
    public $orderby;
    public $limit;
    public $column_prefix = 'ft_profile_';
    public $columns = [
        'ft_profile_tenant_id' => ['name' => 'Tenant #', 'domain' => 'tenant_id'],
        'ft_profile_id' => ['name' => 'Profile #', 'domain' => 'profile_id_sequence'],
        'ft_profile_code' => ['name' => 'Code', 'domain' => 'group_code'],
        'ft_profile_name' => ['name' => 'Name', 'domain' => 'name'],
        'ft_profile_access_id' => ['name' => 'Access ID', 'domain' => 'access_key'],
        'ft_profile_access_key' => ['name' => 'Access Key', 'domain' => 'access_key'],
        'ft_profile_tracking_host' => ['name' => 'Tracking Host', 'domain' => 'host', 'null' => true],
        'ft_profile_inactive' => ['name' => 'Inactive', 'type' => 'boolean']
    ];
    public $constraints = [
        'ft_profiles_pk' => ['type' => 'pk', 'columns' => ['ft_profile_tenant_id', 'ft_profile_id']],
        'ft_profile_code_un' => ['type' => 'unique', 'columns' => ['ft_profile_tenant_id', 'ft_profile_code']],
        'ft_profile_access_id_un' => ['type' => 'unique', 'columns' => ['ft_profile_access_id']],
    ];
    public $indexes = [
        'ft_profiles_fulltext_idx' => ['type' => 'fulltext', 'columns' => ['ft_profile_name', 'ft_profile_code', 'ft_profile_access_id']]
    ];
    public $history = false;
    public $audit = [];
    public $optimistic_lock = true;
    public $options_map = [
        'ft_profile_name' => 'name',
        'ft_profile_inactive' => 'inactive',
    ];
    public $options_active = [
        'ft_profile_inactive' => 0,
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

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

use Object\ActiveRecord;

class GroupsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Groups::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ft_profgrp_tenant_id','ft_profgrp_ft_profile_id','ft_profgrp_ft_group_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ft_profgrp_tenant_id = null {
        get => $this->ft_profgrp_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ft_profgrp_tenant_id', $value);
            $this->ft_profgrp_tenant_id = $value;
        }
    }

    /**
     * Profile #
     *
     *
     *
     * {domain{profile_id}}
     *
     * @var int|null Domain: profile_id Type: integer
     */
    public int|null $ft_profgrp_ft_profile_id = null {
        get => $this->ft_profgrp_ft_profile_id;
        set {
            $this->setFullPkAndFilledColumn('ft_profgrp_ft_profile_id', $value);
            $this->ft_profgrp_ft_profile_id = $value;
        }
    }

    /**
     * Group #
     *
     *
     *
     * {domain{group_id}}
     *
     * @var int|null Domain: group_id Type: integer
     */
    public int|null $ft_profgrp_ft_group_id = null {
        get => $this->ft_profgrp_ft_group_id;
        set {
            $this->setFullPkAndFilledColumn('ft_profgrp_ft_group_id', $value);
            $this->ft_profgrp_ft_group_id = $value;
        }
    }
}

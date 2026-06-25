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
    public array $object_table_pk = ['ft_prjgrp_tenant_id','ft_prjgrp_ft_project_id','ft_prjgrp_ft_group_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ft_prjgrp_tenant_id = null {
        get => $this->ft_prjgrp_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ft_prjgrp_tenant_id', $value);
            $this->ft_prjgrp_tenant_id = $value;
        }
    }

    /**
     * Project #
     *
     *
     *
     * {domain{project_id}}
     *
     * @var int|null Domain: project_id Type: bigint
     */
    public int|null $ft_prjgrp_ft_project_id = null {
        get => $this->ft_prjgrp_ft_project_id;
        set {
            $this->setFullPkAndFilledColumn('ft_prjgrp_ft_project_id', $value);
            $this->ft_prjgrp_ft_project_id = $value;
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
    public int|null $ft_prjgrp_ft_group_id = null {
        get => $this->ft_prjgrp_ft_group_id;
        set {
            $this->setFullPkAndFilledColumn('ft_prjgrp_ft_group_id', $value);
            $this->ft_prjgrp_ft_group_id = $value;
        }
    }

    /**
     * Inactive
     *
     *
     *
     *
     *
     * @var int|null Type: boolean
     */
    public int|null $ft_prjgrp_inactive = 0 {
        get => $this->ft_prjgrp_inactive;
        set {
            $this->setFullPkAndFilledColumn('ft_prjgrp_inactive', $value);
            $this->ft_prjgrp_inactive = $value;
        }
    }
}

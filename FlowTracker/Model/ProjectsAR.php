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

use Object\ActiveRecord;

class ProjectsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Projects::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ft_project_tenant_id','ft_project_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ft_project_tenant_id = null {
        get => $this->ft_project_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ft_project_tenant_id', $value);
            $this->ft_project_tenant_id = $value;
        }
    }

    /**
     * Project #
     *
     *
     *
     * {domain{project_id_sequence}}
     *
     * @var int|null Domain: project_id_sequence Type: bigserial
     */
    public int|null $ft_project_id = null {
        get => $this->ft_project_id;
        set {
            $this->setFullPkAndFilledColumn('ft_project_id', $value);
            $this->ft_project_id = $value;
        }
    }

    /**
     * Code
     *
     *
     *
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $ft_project_code = null {
        get => $this->ft_project_code;
        set {
            $this->setFullPkAndFilledColumn('ft_project_code', $value);
            $this->ft_project_code = $value;
        }
    }

    /**
     * Name
     *
     *
     *
     * {domain{name}}
     *
     * @var string|null Domain: name Type: varchar
     */
    public string|null $ft_project_name = null {
        get => $this->ft_project_name;
        set {
            $this->setFullPkAndFilledColumn('ft_project_name', $value);
            $this->ft_project_name = $value;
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
    public int|null $ft_project_inactive = 0 {
        get => $this->ft_project_inactive;
        set {
            $this->setFullPkAndFilledColumn('ft_project_inactive', $value);
            $this->ft_project_inactive = $value;
        }
    }

    /**
     * Optimistic Lock
     *
     *
     *
     * {domain{optimistic_lock}}
     *
     * @var string|null Domain: optimistic_lock Type: timestamp
     */
    public string|null $ft_project_optimistic_lock = 'now()' {
        get => $this->ft_project_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('ft_project_optimistic_lock', $value);
            $this->ft_project_optimistic_lock = $value;
        }
    }

    /**
     * Inserted Datetime
     *
     *
     *
     *
     *
     * @var string|null Type: timestamp
     */
    public string|null $ft_project_inserted_timestamp = null {
        get => $this->ft_project_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ft_project_inserted_timestamp', $value);
            $this->ft_project_inserted_timestamp = $value;
        }
    }

    /**
     * Inserted User #
     *
     *
     *
     * {domain{user_id}}
     *
     * @var int|null Domain: user_id Type: bigint
     */
    public int|null $ft_project_inserted_user_id = null {
        get => $this->ft_project_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('ft_project_inserted_user_id', $value);
            $this->ft_project_inserted_user_id = $value;
        }
    }

    /**
     * Updated Datetime
     *
     *
     *
     *
     *
     * @var string|null Type: timestamp
     */
    public string|null $ft_project_updated_timestamp = null {
        get => $this->ft_project_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ft_project_updated_timestamp', $value);
            $this->ft_project_updated_timestamp = $value;
        }
    }

    /**
     * Updated User #
     *
     *
     *
     * {domain{user_id}}
     *
     * @var int|null Domain: user_id Type: bigint
     */
    public int|null $ft_project_updated_user_id = null {
        get => $this->ft_project_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('ft_project_updated_user_id', $value);
            $this->ft_project_updated_user_id = $value;
        }
    }
}

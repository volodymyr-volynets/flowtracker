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

class ProfilesAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Profiles::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ft_profile_tenant_id','ft_profile_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ft_profile_tenant_id = null {
        get => $this->ft_profile_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ft_profile_tenant_id', $value);
            $this->ft_profile_tenant_id = $value;
        }
    }

    /**
     * Profile #
     *
     *
     *
     * {domain{profile_id_sequence}}
     *
     * @var int|null Domain: profile_id_sequence Type: serial
     */
    public int|null $ft_profile_id = null {
        get => $this->ft_profile_id;
        set {
            $this->setFullPkAndFilledColumn('ft_profile_id', $value);
            $this->ft_profile_id = $value;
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
    public string|null $ft_profile_code = null {
        get => $this->ft_profile_code;
        set {
            $this->setFullPkAndFilledColumn('ft_profile_code', $value);
            $this->ft_profile_code = $value;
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
    public string|null $ft_profile_name = null {
        get => $this->ft_profile_name;
        set {
            $this->setFullPkAndFilledColumn('ft_profile_name', $value);
            $this->ft_profile_name = $value;
        }
    }

    /**
     * Access ID
     *
     *
     *
     * {domain{access_key}}
     *
     * @var string|null Domain: access_key Type: varchar
     */
    public string|null $ft_profile_access_id = null {
        get => $this->ft_profile_access_id;
        set {
            $this->setFullPkAndFilledColumn('ft_profile_access_id', $value);
            $this->ft_profile_access_id = $value;
        }
    }

    /**
     * Access Key
     *
     *
     *
     * {domain{access_key}}
     *
     * @var string|null Domain: access_key Type: varchar
     */
    public string|null $ft_profile_access_key = null {
        get => $this->ft_profile_access_key;
        set {
            $this->setFullPkAndFilledColumn('ft_profile_access_key', $value);
            $this->ft_profile_access_key = $value;
        }
    }

    /**
     * Tracking Host
     *
     *
     *
     * {domain{host}}
     *
     * @var string|null Domain: host Type: varchar
     */
    public string|null $ft_profile_tracking_host = null {
        get => $this->ft_profile_tracking_host;
        set {
            $this->setFullPkAndFilledColumn('ft_profile_tracking_host', $value);
            $this->ft_profile_tracking_host = $value;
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
    public int|null $ft_profile_inactive = 0 {
        get => $this->ft_profile_inactive;
        set {
            $this->setFullPkAndFilledColumn('ft_profile_inactive', $value);
            $this->ft_profile_inactive = $value;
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
    public string|null $ft_profile_optimistic_lock = 'now()' {
        get => $this->ft_profile_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('ft_profile_optimistic_lock', $value);
            $this->ft_profile_optimistic_lock = $value;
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
    public string|null $ft_profile_inserted_timestamp = null {
        get => $this->ft_profile_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ft_profile_inserted_timestamp', $value);
            $this->ft_profile_inserted_timestamp = $value;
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
    public int|null $ft_profile_inserted_user_id = null {
        get => $this->ft_profile_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('ft_profile_inserted_user_id', $value);
            $this->ft_profile_inserted_user_id = $value;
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
    public string|null $ft_profile_updated_timestamp = null {
        get => $this->ft_profile_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ft_profile_updated_timestamp', $value);
            $this->ft_profile_updated_timestamp = $value;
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
    public int|null $ft_profile_updated_user_id = null {
        get => $this->ft_profile_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('ft_profile_updated_user_id', $value);
            $this->ft_profile_updated_user_id = $value;
        }
    }
}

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

class TrackersAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Trackers::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ft_tracker_tenant_id','ft_tracker_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ft_tracker_tenant_id = null {
        get => $this->ft_tracker_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ft_tracker_tenant_id', $value);
            $this->ft_tracker_tenant_id = $value;
        }
    }

    /**
     * Tracker #
     *
     *
     *
     * {domain{tracker_id_sequence}}
     *
     * @var int|null Domain: tracker_id_sequence Type: bigserial
     */
    public int|null $ft_tracker_id = null {
        get => $this->ft_tracker_id;
        set {
            $this->setFullPkAndFilledColumn('ft_tracker_id', $value);
            $this->ft_tracker_id = $value;
        }
    }

    /**
     * Tracker UUID
     *
     *
     *
     * {domain{uuid}}
     *
     * @var string|null Domain: uuid Type: char
     */
    public string|null $ft_tracker_uuid = null {
        get => $this->ft_tracker_uuid;
        set {
            $this->setFullPkAndFilledColumn('ft_tracker_uuid', $value);
            $this->ft_tracker_uuid = $value;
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
    public string|null $ft_tracker_name = null {
        get => $this->ft_tracker_name;
        set {
            $this->setFullPkAndFilledColumn('ft_tracker_name', $value);
            $this->ft_tracker_name = $value;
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
    public int|null $ft_tracker_ft_project_id = null {
        get => $this->ft_tracker_ft_project_id;
        set {
            $this->setFullPkAndFilledColumn('ft_tracker_ft_project_id', $value);
            $this->ft_tracker_ft_project_id = $value;
        }
    }

    /**
     * Campaign #
     *
     *
     *
     * {domain{campaign_id}}
     *
     * @var int|null Domain: campaign_id Type: integer
     */
    public int|null $ft_tracker_ft_campaign_id = null {
        get => $this->ft_tracker_ft_campaign_id;
        set {
            $this->setFullPkAndFilledColumn('ft_tracker_ft_campaign_id', $value);
            $this->ft_tracker_ft_campaign_id = $value;
        }
    }

    /**
     * Conversion Code
     *
     *
     *
     * {domain{group_code}}
     *
     * @var string|null Domain: group_code Type: varchar
     */
    public string|null $ft_tracker_ft_conversion_code = null {
        get => $this->ft_tracker_ft_conversion_code;
        set {
            $this->setFullPkAndFilledColumn('ft_tracker_ft_conversion_code', $value);
            $this->ft_tracker_ft_conversion_code = $value;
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
    public int|null $ft_tracker_ft_profile_id = null {
        get => $this->ft_tracker_ft_profile_id;
        set {
            $this->setFullPkAndFilledColumn('ft_tracker_ft_profile_id', $value);
            $this->ft_tracker_ft_profile_id = $value;
        }
    }

    /**
     * Application Layer Type Code
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $ft_tracker_tm_applaytype_code = null {
        get => $this->ft_tracker_tm_applaytype_code;
        set {
            $this->setFullPkAndFilledColumn('ft_tracker_tm_applaytype_code', $value);
            $this->ft_tracker_tm_applaytype_code = $value;
        }
    }

    /**
     * Environment Code
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $ft_tracker_tm_environment_code = null {
        get => $this->ft_tracker_tm_environment_code;
        set {
            $this->setFullPkAndFilledColumn('ft_tracker_tm_environment_code', $value);
            $this->ft_tracker_tm_environment_code = $value;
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
    public int|null $ft_tracker_inactive = 0 {
        get => $this->ft_tracker_inactive;
        set {
            $this->setFullPkAndFilledColumn('ft_tracker_inactive', $value);
            $this->ft_tracker_inactive = $value;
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
    public string|null $ft_tracker_optimistic_lock = 'now()' {
        get => $this->ft_tracker_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('ft_tracker_optimistic_lock', $value);
            $this->ft_tracker_optimistic_lock = $value;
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
    public string|null $ft_tracker_inserted_timestamp = null {
        get => $this->ft_tracker_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ft_tracker_inserted_timestamp', $value);
            $this->ft_tracker_inserted_timestamp = $value;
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
    public int|null $ft_tracker_inserted_user_id = null {
        get => $this->ft_tracker_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('ft_tracker_inserted_user_id', $value);
            $this->ft_tracker_inserted_user_id = $value;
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
    public string|null $ft_tracker_updated_timestamp = null {
        get => $this->ft_tracker_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ft_tracker_updated_timestamp', $value);
            $this->ft_tracker_updated_timestamp = $value;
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
    public int|null $ft_tracker_updated_user_id = null {
        get => $this->ft_tracker_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('ft_tracker_updated_user_id', $value);
            $this->ft_tracker_updated_user_id = $value;
        }
    }
}

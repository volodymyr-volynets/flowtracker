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

class CampaignsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Campaigns::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ft_campaign_tenant_id','ft_campaign_id'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ft_campaign_tenant_id = null {
        get => $this->ft_campaign_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ft_campaign_tenant_id', $value);
            $this->ft_campaign_tenant_id = $value;
        }
    }

    /**
     * Campaign #
     *
     *
     *
     * {domain{campaign_id_sequence}}
     *
     * @var int|null Domain: campaign_id_sequence Type: serial
     */
    public int|null $ft_campaign_id = null {
        get => $this->ft_campaign_id;
        set {
            $this->setFullPkAndFilledColumn('ft_campaign_id', $value);
            $this->ft_campaign_id = $value;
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
    public string|null $ft_campaign_code = null {
        get => $this->ft_campaign_code;
        set {
            $this->setFullPkAndFilledColumn('ft_campaign_code', $value);
            $this->ft_campaign_code = $value;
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
    public string|null $ft_campaign_name = null {
        get => $this->ft_campaign_name;
        set {
            $this->setFullPkAndFilledColumn('ft_campaign_name', $value);
            $this->ft_campaign_name = $value;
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
    public int|null $ft_campaign_inactive = 0 {
        get => $this->ft_campaign_inactive;
        set {
            $this->setFullPkAndFilledColumn('ft_campaign_inactive', $value);
            $this->ft_campaign_inactive = $value;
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
    public string|null $ft_campaign_optimistic_lock = 'now()' {
        get => $this->ft_campaign_optimistic_lock;
        set {
            $this->setFullPkAndFilledColumn('ft_campaign_optimistic_lock', $value);
            $this->ft_campaign_optimistic_lock = $value;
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
    public string|null $ft_campaign_inserted_timestamp = null {
        get => $this->ft_campaign_inserted_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ft_campaign_inserted_timestamp', $value);
            $this->ft_campaign_inserted_timestamp = $value;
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
    public int|null $ft_campaign_inserted_user_id = null {
        get => $this->ft_campaign_inserted_user_id;
        set {
            $this->setFullPkAndFilledColumn('ft_campaign_inserted_user_id', $value);
            $this->ft_campaign_inserted_user_id = $value;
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
    public string|null $ft_campaign_updated_timestamp = null {
        get => $this->ft_campaign_updated_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ft_campaign_updated_timestamp', $value);
            $this->ft_campaign_updated_timestamp = $value;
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
    public int|null $ft_campaign_updated_user_id = null {
        get => $this->ft_campaign_updated_user_id;
        set {
            $this->setFullPkAndFilledColumn('ft_campaign_updated_user_id', $value);
            $this->ft_campaign_updated_user_id = $value;
        }
    }
}

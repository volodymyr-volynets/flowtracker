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

class EventsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Events::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ft_event_tenant_id','ft_event_uuid'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ft_event_tenant_id = null {
        get => $this->ft_event_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ft_event_tenant_id', $value);
            $this->ft_event_tenant_id = $value;
        }
    }

    /**
     * Event UUID
     *
     *
     *
     * {domain{uuid}}
     *
     * @var string|null Domain: uuid Type: char
     */
    public string|null $ft_event_uuid = null {
        get => $this->ft_event_uuid;
        set {
            $this->setFullPkAndFilledColumn('ft_event_uuid', $value);
            $this->ft_event_uuid = $value;
        }
    }

    /**
     * Timestamp
     *
     *
     *
     * {domain{timestamp_now}}
     *
     * @var string|null Domain: timestamp_now Type: timestamp
     */
    public string|null $ft_event_timestamp = 'now()' {
        get => $this->ft_event_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ft_event_timestamp', $value);
            $this->ft_event_timestamp = $value;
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
    public string|null $ft_event_name = null {
        get => $this->ft_event_name;
        set {
            $this->setFullPkAndFilledColumn('ft_event_name', $value);
            $this->ft_event_name = $value;
        }
    }

    /**
     * Flow UUID
     *
     *
     *
     * {domain{uuid}}
     *
     * @var string|null Domain: uuid Type: char
     */
    public string|null $ft_event_ft_flow_uuid = null {
        get => $this->ft_event_ft_flow_uuid;
        set {
            $this->setFullPkAndFilledColumn('ft_event_ft_flow_uuid', $value);
            $this->ft_event_ft_flow_uuid = $value;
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
    public int|null $ft_event_ft_project_id = null {
        get => $this->ft_event_ft_project_id;
        set {
            $this->setFullPkAndFilledColumn('ft_event_ft_project_id', $value);
            $this->ft_event_ft_project_id = $value;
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
    public int|null $ft_event_ft_campaign_id = null {
        get => $this->ft_event_ft_campaign_id;
        set {
            $this->setFullPkAndFilledColumn('ft_event_ft_campaign_id', $value);
            $this->ft_event_ft_campaign_id = $value;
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
    public string|null $ft_event_tm_applaytype_code = null {
        get => $this->ft_event_tm_applaytype_code;
        set {
            $this->setFullPkAndFilledColumn('ft_event_tm_applaytype_code', $value);
            $this->ft_event_tm_applaytype_code = $value;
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
    public string|null $ft_event_tm_environment_code = null {
        get => $this->ft_event_tm_environment_code;
        set {
            $this->setFullPkAndFilledColumn('ft_event_tm_environment_code', $value);
            $this->ft_event_tm_environment_code = $value;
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
    public string|null $ft_event_ft_conversion_code = null {
        get => $this->ft_event_ft_conversion_code;
        set {
            $this->setFullPkAndFilledColumn('ft_event_ft_conversion_code', $value);
            $this->ft_event_ft_conversion_code = $value;
        }
    }

    /**
     * User #
     *
     *
     *
     * {domain{user_id}}
     *
     * @var int|null Domain: user_id Type: bigint
     */
    public int|null $ft_event_um_user_id = null {
        get => $this->ft_event_um_user_id;
        set {
            $this->setFullPkAndFilledColumn('ft_event_um_user_id', $value);
            $this->ft_event_um_user_id = $value;
        }
    }

    /**
     * User IP
     *
     *
     *
     * {domain{ip}}
     *
     * @var string|null Domain: ip Type: varchar
     */
    public string|null $ft_event_um_user_ip = null {
        get => $this->ft_event_um_user_ip;
        set {
            $this->setFullPkAndFilledColumn('ft_event_um_user_ip', $value);
            $this->ft_event_um_user_ip = $value;
        }
    }

    /**
     * Host
     *
     *
     *
     * {domain{host}}
     *
     * @var string|null Domain: host Type: varchar
     */
    public string|null $ft_event_host = null {
        get => $this->ft_event_host;
        set {
            $this->setFullPkAndFilledColumn('ft_event_host', $value);
            $this->ft_event_host = $value;
        }
    }

    /**
     * URL
     *
     *
     *
     * {domain{url}}
     *
     * @var string|null Domain: url Type: text
     */
    public string|null $ft_event_url = null {
        get => $this->ft_event_url;
        set {
            $this->setFullPkAndFilledColumn('ft_event_url', $value);
            $this->ft_event_url = $value;
        }
    }

    /**
     * User Agent
     *
     *
     *
     * {domain{user_agent}}
     *
     * @var string|null Domain: user_agent Type: varchar
     */
    public string|null $ft_event_user_agent = null {
        get => $this->ft_event_user_agent;
        set {
            $this->setFullPkAndFilledColumn('ft_event_user_agent', $value);
            $this->ft_event_user_agent = $value;
        }
    }
}

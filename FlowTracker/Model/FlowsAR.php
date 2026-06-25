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

class FlowsAR extends ActiveRecord
{
    /**
     * @var string
     */
    public string $object_table_class = Flows::class;

    /**
     * @var array
     */
    public array $object_table_pk = ['ft_flow_tenant_id','ft_flow_uuid'];

    /**
     * Tenant #
     *
     *
     *
     * {domain{tenant_id}}
     *
     * @var int|null Domain: tenant_id Type: integer
     */
    public int|null $ft_flow_tenant_id = null {
        get => $this->ft_flow_tenant_id;
        set {
            $this->setFullPkAndFilledColumn('ft_flow_tenant_id', $value);
            $this->ft_flow_tenant_id = $value;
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
    public string|null $ft_flow_uuid = null {
        get => $this->ft_flow_uuid;
        set {
            $this->setFullPkAndFilledColumn('ft_flow_uuid', $value);
            $this->ft_flow_uuid = $value;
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
    public string|null $ft_flow_timestamp = 'now()' {
        get => $this->ft_flow_timestamp;
        set {
            $this->setFullPkAndFilledColumn('ft_flow_timestamp', $value);
            $this->ft_flow_timestamp = $value;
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
    public int|null $ft_flow_ft_project_id = null {
        get => $this->ft_flow_ft_project_id;
        set {
            $this->setFullPkAndFilledColumn('ft_flow_ft_project_id', $value);
            $this->ft_flow_ft_project_id = $value;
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
    public int|null $ft_flow_ft_campaign_id = null {
        get => $this->ft_flow_ft_campaign_id;
        set {
            $this->setFullPkAndFilledColumn('ft_flow_ft_campaign_id', $value);
            $this->ft_flow_ft_campaign_id = $value;
        }
    }

    /**
     * Code
     *
     *
     *
     * {domain{code}}
     *
     * @var string|null Domain: code Type: varchar
     */
    public string|null $ft_flow_tm_environment_code = null {
        get => $this->ft_flow_tm_environment_code;
        set {
            $this->setFullPkAndFilledColumn('ft_flow_tm_environment_code', $value);
            $this->ft_flow_tm_environment_code = $value;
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
    public string|null $ft_flow_name = null {
        get => $this->ft_flow_name;
        set {
            $this->setFullPkAndFilledColumn('ft_flow_name', $value);
            $this->ft_flow_name = $value;
        }
    }
}

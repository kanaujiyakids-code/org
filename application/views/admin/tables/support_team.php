<?php

defined('BASEPATH') or exit('No direct script access allowed');



$aColumns = [
    db_prefix() . 'staff.firstname as firstname',
    db_prefix() . 'staff.lastname as lastname',
    db_prefix() . 'staff.staffid as staffid',
    // Tickets
    'COUNT(DISTINCT CASE WHEN ' . db_prefix() . 'tickets.status != 1 THEN ' . db_prefix() . 'tickets.ticketid END) as total_tickets',
    'COUNT(DISTINCT CASE WHEN ' . db_prefix() . 'tickets.status = 1 THEN ' . db_prefix() . 'tickets.ticketid END) as total_open_tickets',
    'COUNT(DISTINCT CASE WHEN ' . db_prefix() . 'tickets.service = 1 THEN ' . db_prefix() . 'tickets.ticketid END) as total_visits',
    // contracts
    // Total AMC (active)
    'COUNT(DISTINCT CASE 
        WHEN ' . db_prefix() . 'tickets.serialno > 0
            AND EXISTS (
                SELECT 1
                FROM ' . db_prefix() . 'contracts c
                INNER JOIN ' . db_prefix() . 'contracts_types ct ON ct.id = c.contract_type
                INNER JOIN (
                    SELECT c2.client, c2.dateend AS max_date
                    FROM ' . db_prefix() . 'contracts c2
                    INNER JOIN ' . db_prefix() . 'contracts_types ct2 ON ct2.id = c2.contract_type
                    WHERE (ct2.name LIKE "%amc%" OR ct2.name LIKE "%free support%")
                    AND c2.dateend = (
                        SELECT MAX(dateend)
                        FROM ' . db_prefix() . 'contracts c3
                        INNER JOIN ' . db_prefix() . 'contracts_types ct3 ON ct3.id = c3.contract_type
                        WHERE (ct3.name LIKE "%amc%" OR ct3.name LIKE "%free support%")
                        AND c3.client = c2.client
                    )
                ) latest 
                    ON c.client = latest.client 
                   AND c.dateend = latest.max_date
                WHERE (ct.name LIKE "%amc%" OR ct.name LIKE "%free support%")
                AND c.dateend >= CURDATE()
                AND c.client = ' . db_prefix() . 'tickets.userid
            )
        THEN ' . db_prefix() . 'tickets.ticketid
    END) as total_amc',

    // Inactive AMC (expired)
    'COUNT(DISTINCT CASE 
    WHEN ' . db_prefix() . 'tickets.serialno > 0
            AND EXISTS (
                SELECT 1
                FROM ' . db_prefix() . 'contracts c
                INNER JOIN ' . db_prefix() . 'contracts_types ct ON ct.id = c.contract_type
                INNER JOIN (
                    SELECT c2.client, c2.dateend AS max_date
                    FROM ' . db_prefix() . 'contracts c2
                    INNER JOIN ' . db_prefix() . 'contracts_types ct2 ON ct2.id = c2.contract_type
                    WHERE (ct2.name LIKE "%amc%" OR ct2.name LIKE "%free support%")
                    AND c2.dateend = (
                        SELECT MAX(dateend)
                        FROM ' . db_prefix() . 'contracts c3
                        INNER JOIN ' . db_prefix() . 'contracts_types ct3 ON ct3.id = c3.contract_type
                        WHERE (ct3.name LIKE "%amc%" OR ct3.name LIKE "%free support%")
                        AND c3.client = c2.client
                    )
                ) latest 
                    ON c.client = latest.client 
                   AND c.dateend = latest.max_date
                WHERE (ct.name LIKE "%amc%" OR ct.name LIKE "%free support%")
                AND c.dateend < CURDATE()
                AND c.client = ' . db_prefix() . 'tickets.userid
            )
        THEN ' . db_prefix() . 'tickets.ticketid
    END) as inactive_amc',

    'COUNT(DISTINCT CASE 
        WHEN  ' . db_prefix() . 'tickets.serialno = 0
        THEN ' . db_prefix() . 'tickets.ticketid 
    END) as total_non_amc',
    'COUNT(DISTINCT CASE 
        WHEN ' . db_prefix() . 'contracts.dateend >= CURDATE() 
            AND ' . db_prefix() . 'contracts_types.name LIKE "%TSS%" 
            AND ' . db_prefix() . 'tickets.serialno = ' . db_prefix() . 'contracts.subject
        THEN ' . db_prefix() . 'contracts.id
    END) tss_total_active_contracts',
    'COUNT(DISTINCT CASE 
        WHEN ' . db_prefix() . 'contracts.dateend < CURDATE() 
            AND ' . db_prefix() . 'contracts_types.name LIKE "%TSS%" 
            AND ' . db_prefix() . 'tickets.serialno = ' . db_prefix() . 'contracts.subject
        THEN ' . db_prefix() . 'contracts.id
    END) as tss_total_inactive_contracts',
];



$sIndexColumn = 'ticketid';

$sTable       = db_prefix() . 'tickets';



$join = [
    'LEFT JOIN ' . db_prefix() . 'staff ON ' . db_prefix() . 'staff.staffid = ' . db_prefix() . 'tickets.assigned',
    'LEFT JOIN ' . db_prefix() . 'clients ON ' . db_prefix() . 'clients.userid = ' . db_prefix() . 'tickets.userid',
    'LEFT JOIN ' . db_prefix() . 'contracts ON ' . db_prefix() . 'contracts.client = ' . db_prefix() . 'tickets.userid',
    'LEFT JOIN ' . db_prefix() . 'contracts_types ON ' . db_prefix() . 'contracts_types.id = ' . db_prefix() . 'contracts.contract_type',
];


$where = [];

$filter = [];


array_push($where, "AND (" . db_prefix() . "staff.accounts_manager != 'yes' OR " . db_prefix() . "staff.accounts_manager IS NULL)");
array_push($where, "AND " . db_prefix() . "staff.active = 1");


if (!empty($params['from_date']) && !empty($params['to_date'])) {
    $from_date = $params['from_date'];
    $to_date = $params['to_date'];

    $aColumns[3] = 'COUNT(DISTINCT CASE WHEN ' . db_prefix() . 'tickets.status != 1 AND DATE(' . db_prefix() . 'tickets.date) BETWEEN "' . $from_date . '" AND "' . $to_date . '" THEN ' . db_prefix() . 'tickets.ticketid END) as total_tickets';
    $aColumns[5] = 'COUNT(DISTINCT CASE WHEN ' . db_prefix() . 'tickets.service = 1 AND DATE(' . db_prefix() . 'tickets.date) BETWEEN "' . $from_date . '" AND "' . $to_date . '" THEN ' . db_prefix() . 'tickets.ticketid END) as total_visits';
    $aColumns[6] = 'COUNT(DISTINCT CASE 
    WHEN ' . db_prefix() . 'tickets.serialno > 0
        AND DATE(' . db_prefix() . 'tickets.date) BETWEEN "' . $from_date . '" AND "' . $to_date . '"
        AND EXISTS (
            SELECT 1
            FROM ' . db_prefix() . 'contracts c
            INNER JOIN ' . db_prefix() . 'contracts_types ct ON ct.id = c.contract_type
            INNER JOIN (
                SELECT c2.client, c2.dateend AS max_date
                FROM ' . db_prefix() . 'contracts c2
                INNER JOIN ' . db_prefix() . 'contracts_types ct2 ON ct2.id = c2.contract_type
                WHERE 
                  c2.dateend = (
                      SELECT MAX(dateend)
                      FROM ' . db_prefix() . 'contracts c3
                      INNER JOIN ' . db_prefix() . 'contracts_types ct3 ON ct3.id = c3.contract_type
                      WHERE (ct3.name LIKE "%amc%"
                        OR ct3.name LIKE "%FREE%")
                        AND c3.client = c2.client
                  )
                  AND (ct2.name LIKE "%amc%"
                  OR ct2.name LIKE "%FREE%")
            ) latest ON c.client = latest.client AND c.dateend = latest.max_date
            WHERE (ct.name LIKE "%FREE%"
              OR ct.name LIKE "%amc%")
              AND c.dateend >= CURDATE()
              AND c.client = ' . db_prefix() . 'tickets.userid
        )
    THEN ' . db_prefix() . 'tickets.ticketid
    END) as total_amc';

    $aColumns[7] = 'COUNT(DISTINCT CASE 
    WHEN ' . db_prefix() . 'tickets.serialno > 0
        AND DATE(' . db_prefix() . 'tickets.date) BETWEEN "' . $from_date . '" AND "' . $to_date . '"
        AND EXISTS (
            SELECT 1
            FROM ' . db_prefix() . 'contracts c
            INNER JOIN ' . db_prefix() . 'contracts_types ct ON ct.id = c.contract_type
            INNER JOIN (
                SELECT c2.client, c2.dateend AS max_date
                FROM ' . db_prefix() . 'contracts c2
                INNER JOIN ' . db_prefix() . 'contracts_types ct2 ON ct2.id = c2.contract_type
                WHERE 
                  c2.dateend = (
                      SELECT MAX(dateend)
                      FROM ' . db_prefix() . 'contracts c3
                      INNER JOIN ' . db_prefix() . 'contracts_types ct3 ON ct3.id = c3.contract_type
                      WHERE (ct3.name LIKE "%amc%"
                        OR ct3.name LIKE "%FREE%")
                        AND c3.client = c2.client
                  )
                  AND (ct2.name LIKE "%amc%"
                  OR ct2.name LIKE "%FREE%")
            ) latest ON c.client = latest.client AND c.dateend = latest.max_date
            WHERE (ct.name LIKE "%FREE%"
              OR ct.name LIKE "%amc%")
              AND c.dateend < CURDATE()
              AND c.client = ' . db_prefix() . 'tickets.userid
        )
    THEN ' . db_prefix() . 'tickets.ticketid
    END) as inactive_amc';


    $aColumns[8] = 'COUNT(DISTINCT CASE 
    WHEN ' . db_prefix() . 'tickets.serialno = 0
        AND DATE(' . db_prefix() . 'tickets.date) BETWEEN "' . $from_date . '" AND "' . $to_date . '"
        THEN ' . db_prefix() . 'tickets.ticketid 
    END) as total_non_amc';
    $aColumns[9] = 'COUNT(DISTINCT CASE 
        WHEN ' . db_prefix() . 'contracts.dateend >= CURDATE() 
            AND ' . db_prefix() . 'contracts_types.name LIKE "%TSS%" 
            AND DATE(' . db_prefix() . 'tickets.date) BETWEEN "' . $from_date . '" AND "' . $to_date . '" 
            AND ' . db_prefix() . 'tickets.serialno = ' . db_prefix() . 'contracts.subject
        THEN ' . db_prefix() . 'contracts.id
    END) as tss_total_active_contracts';
    $aColumns[10] = 'COUNT(DISTINCT CASE 
        WHEN ' . db_prefix() . 'contracts.dateend < CURDATE() 
            AND ' . db_prefix() . 'contracts_types.name LIKE "%TSS%" 
            AND DATE(' . db_prefix() . 'tickets.date) BETWEEN "' . $from_date . '" AND "' . $to_date . '" 
            AND ' . db_prefix() . 'tickets.serialno = ' . db_prefix() . 'contracts.subject
        THEN ' . db_prefix() . 'contracts.id
    END) as tss_total_inactive_contracts';
}

$sGroupBy = 'GROUP BY ' . db_prefix() . 'staff.staffid HAVING total_tickets > 0';

$result = data_tables_init($aColumns, $sIndexColumn, $sTable, $join, $where, [], $sGroupBy);


$output  = $result['output'];

$rResult = $result['rResult'];

$totalRow = [
    'name' => '<p style="font-weight: bold">Total</p>',
    'total_tickets' => 0,
    'total_open_tickets' => 0,
    'total_visits' => 0,
    'total_amc' => 0,
    'inactive_amc' => 0,
    'total_non_amc' => 0,
    'tss_total_active_contracts' => 0,
    'tss_total_inactive_contracts' => 0,
];

foreach ($rResult as $aRow) {

    $row = [];

    

    $row[] = $aRow['firstname']." ".$aRow['lastname'];

    if (!empty($params['from_date']) && !empty($params['to_date'])) {

        $from_date = $params['from_date'];

        $to_date = $params['to_date'];

        $row[] = "<a href='support_teams/support_teams_tickets?type=no_of_tickets&staffid=" . $aRow['staffid'] . "&from_date=" . $from_date . "&to_date=" . $to_date ."' target='_blank'>" . $aRow['total_tickets'] . "</a>";
        $totalRow['total_tickets'] += $aRow['total_tickets'];

        $row[] = "<a href='support_teams/support_teams_tickets?type=open_tickets&staffid=" . $aRow['staffid'] . "&from_date=" . $from_date . "&to_date=" . $to_date ."' target='_blank'>".$aRow['total_open_tickets']."</a>";
        $totalRow['total_open_tickets'] += $aRow['total_open_tickets'];

        $row[] = "<a href='support_teams/support_teams_tickets?type=services&staffid=" . $aRow['staffid'] . "&from_date=" . $from_date . "&to_date=" . $to_date ."' target='_blank'>".$aRow['total_visits']."</a>";
        $totalRow['total_visits'] += $aRow['total_visits'];

        $row[] = "<a href='support_teams/support_team_contracts?type=total_amc&staffid=".$aRow['staffid']."&from_date=" . $from_date . "&to_date=" . $to_date ."' target='_blank'>".$aRow['total_amc']."</a>";
        $totalRow['total_amc'] += $aRow['total_amc'];

        $row[] = "<a href='support_teams/support_team_contracts?type=inactive_amc&staffid=".$aRow['staffid']."&from_date=" . $from_date . "&to_date=" . $to_date ."' target='_blank'>".$aRow['inactive_amc']."</a>";
        $totalRow['inactive_amc'] += $aRow['inactive_amc'];

        $row[] = "<a href='support_teams/support_team_contracts?type=non_amc&staffid=".$aRow['staffid']."&from_date=" . $from_date . "&to_date=" . $to_date ."' target='_blank'>".$aRow['total_non_amc']."</a>";
        $totalRow['total_non_amc'] += $aRow['total_non_amc'];

        $row[] = "<a href='support_teams/support_team_contracts?type=tss_active&staffid=".$aRow['staffid']."&from_date=" . $from_date . "&to_date=" . $to_date ."' target='_blank'>".$aRow['tss_total_active_contracts']."</a>";
        $totalRow['tss_total_active_contracts'] += $aRow['tss_total_active_contracts'];

        $row[] = "<a href='support_teams/support_team_contracts?type=tss_inactive&staffid=".$aRow['staffid']."&from_date=" . $from_date . "&to_date=" . $to_date ."' target='_blank'>".$aRow['tss_total_inactive_contracts']."</a>";
        $totalRow['tss_total_inactive_contracts'] += $aRow['tss_total_inactive_contracts'];

    }

    else{

        $row[] = "<a href='support_teams/support_teams_tickets?type=no_of_tickets&staffid=" . $aRow['staffid'] . "' target='_blank'>" . $aRow['total_tickets'] . "</a>";
        $totalRow['total_tickets'] += $aRow['total_tickets'];

        $row[] = "<a href='support_teams/support_teams_tickets?type=open_tickets&staffid=" . $aRow['staffid'] . "' target='_blank'>".$aRow['total_open_tickets']."</a>";
        $totalRow['total_open_tickets'] += $aRow['total_open_tickets'];

        $row[] = "<a href='support_teams/support_teams_tickets?type=services&staffid=" . $aRow['staffid'] . "' target='_blank'>".$aRow['total_visits']."</a>";
        $totalRow['total_visits'] += $aRow['total_visits'];

        $row[] = "<a href='support_teams/support_team_contracts?type=total_amc&staffid=".$aRow['staffid']."' target='_blank'>".$aRow['total_amc']."</a>";
        $totalRow['total_amc'] += $aRow['total_amc'];

        $row[] = "<a href='support_teams/support_team_contracts?type=inactive_amc&staffid=".$aRow['staffid']."' target='_blank'>".$aRow['inactive_amc']."</a>";
        $totalRow['inactive_amc'] += $aRow['inactive_amc'];

        $row[] = "<a href='support_teams/support_team_contracts?type=non_amc&staffid=".$aRow['staffid']."' target='_blank'>".$aRow['total_non_amc']."</a>";
        $totalRow['total_non_amc'] += $aRow['total_non_amc'];

        $row[] = "<a href='support_teams/support_team_contracts?type=tss_active&staffid=".$aRow['staffid']."' target='_blank'>".$aRow['tss_total_active_contracts']."</a>";
        $totalRow['tss_total_active_contracts'] += $aRow['tss_total_active_contracts'];

        $row[] = "<a href='support_teams/support_team_contracts?type=tss_inactive&staffid=".$aRow['staffid']."' target='_blank'>".$aRow['tss_total_inactive_contracts']."</a>";
        $totalRow['tss_total_inactive_contracts'] += $aRow['tss_total_inactive_contracts'];

    }

    $output['aaData'][] = $row;

}

if (!empty($params['from_date']) && !empty($params['to_date'])) {

    $output['aaData'][] = [
        $totalRow['name'],
        '<a href="support_teams/support_teams_tickets?type=t_total_tickets&from_date='. $from_date .'&to_date=' . $to_date .'" target="_blank">' . $totalRow['total_tickets'] . '</a>',
        '<a href="support_teams/support_teams_tickets?type=t_open_tickets&from_date='. $from_date .'&to_date=' . $to_date .'" target="_blank">' . $totalRow['total_open_tickets'] . '</a>',
        '<a href="support_teams/support_teams_tickets?type=t_services&from_date='. $from_date .'&to_date=' . $to_date .'" target="_blank">' . $totalRow['total_visits'] . '</a>',
        '<a href="support_teams/support_team_contracts?type=t_total_amc&from_date='. $from_date .'&to_date=' . $to_date .'" target="_blank">' . $totalRow['total_amc'] . '</a>',
        '<a href="support_teams/support_team_contracts?type=t_inactive_amc&from_date='. $from_date .'&to_date=' . $to_date .'" target="_blank">' . $totalRow['inactive_amc'] . '</a>',
        '<a href="support_teams/support_team_contracts?type=t_non_amc&from_date='. $from_date .'&to_date=' . $to_date .'" target="_blank">' . $totalRow['total_non_amc'] . '</a>',
        '<a href="support_teams/support_team_contracts?type=t_tss_active&from_date='. $from_date .'&to_date=' . $to_date .'" target="_blank">' . $totalRow['tss_total_active_contracts'] . '</a>',
        '<a href="support_teams/support_team_contracts?type=t_tss_inactive&from_date='. $from_date .'&to_date=' . $to_date .'" target="_blank">' . $totalRow['tss_total_inactive_contracts'] . '</a>',
        // Add other totals with anchor tags here
    ];
}else{
    $output['aaData'][] = [
        $totalRow['name'],
        '<a href="support_teams/support_teams_tickets?type=t_total_tickets" target="_blank">' . $totalRow['total_tickets'] . '</a>',
        '<a href="support_teams/support_teams_tickets?type=t_open_tickets" target="_blank">' . $totalRow['total_open_tickets'] . '</a>',
        '<a href="support_teams/support_teams_tickets?type=t_services" target="_blank">' . $totalRow['total_visits'] . '</a>',
        '<a href="support_teams/support_team_contracts?type=t_total_amc" target="_blank">' . $totalRow['total_amc'] . '</a>',
        '<a href="support_teams/support_team_contracts?type=t_inactive_amc" target="_blank">' . $totalRow['inactive_amc'] . '</a>',
        '<a href="support_teams/support_team_contracts?type=t_non_amc" target="_blank">' . $totalRow['total_non_amc'] . '</a>',
        '<a href="support_teams/support_team_contracts?type=t_tss_active" target="_blank">' . $totalRow['tss_total_active_contracts'] . '</a>',
        '<a href="support_teams/support_team_contracts?type=t_tss_inactive" target="_blank">' . $totalRow['tss_total_inactive_contracts'] . '</a>',
        // Add other totals with anchor tags here
    ];
}
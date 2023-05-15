<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Clients_report_model extends App_Model
{
    
    public function get_total_clients($staffId = null)
    {
        $this->db->select('COUNT(DISTINCT userid) as total');
        $this->db->from('tblclients');
        if ($staffId) {
            $this->db->join('tblcustomer_admins', 'tblcustomer_admins.customer_id = tblclients.userid', 'LEFT');
            $this->db->where('tblcustomer_admins.staff_id', $staffId);
        }

        return $this->db->get()->row()->total ?? 0;
    }

    public function get_visit_count($staffId = null, $dateFrom = null, $dateTo = null)
    {
        $this->db->select('c.userid');
        $this->db->from('tblclients c');
        $this->db->where("EXISTS (
            SELECT 1 
            FROM tblcall_logs cl
            WHERE cl.clientid = c.userid
              AND cl.customer_type = 'customer'"
            . ($staffId ? " AND cl.staffid = " . (int) $staffId : "") 
            . ($dateFrom && $dateTo 
                ? " AND DATE(cl.call_start_time) BETWEEN " 
                  . $this->db->escape($dateFrom) . " AND " . $this->db->escape($dateTo)
                : "") . "
        )", null, false);
    
        $this->db->group_by('c.userid');
        $query = $this->db->get();
    
        return $query->num_rows(); // should now match 355
    }
    
    
    /**
     * Get total proposals count
     */
    public function get_proposals_count($staffId = null, $dateFrom = null, $dateTo = null)
    {
        $this->db->select('c.userid');
        $this->db->from('tblclients c');
    
        // Build EXISTS subquery
        $exists = "EXISTS (
            SELECT 1
            FROM tblproposals p
            WHERE p.rel_id = c.userid
              AND p.rel_type = 'customer'";
    
        if ($staffId) {
            $exists .= " AND p.addedfrom = " . (int)$staffId;
        }
    
        if ($dateFrom && $dateTo) {
            $exists .= " AND DATE(p.datecreated) BETWEEN " 
                     . $this->db->escape($dateFrom) . " AND " . $this->db->escape($dateTo);
        }
    
        $exists .= ")";
    
        $this->db->where($exists, null, false);
        $this->db->group_by('c.userid'); // ✅ ensures unique clients only
    
        $query = $this->db->get();
        return $query->num_rows();
    }
    
    /**
     * Get total reminders count
     */
    public function get_reminders_count($staffId = null, $dateFrom = null, $dateTo = null)
    {
        $this->db->select('c.userid');
        $this->db->from('tblclients c');
    
        // Build EXISTS subquery
        $exists = "EXISTS (
            SELECT 1
            FROM tblreminders r
            WHERE r.rel_id = c.userid
              AND r.rel_type = 'customer'";
    
        if ($staffId) {
            $exists .= " AND r.creator = " . (int)$staffId;
        }
    
        if ($dateFrom && $dateTo) {
            $exists .= " AND DATE(r.date) BETWEEN " 
                     . $this->db->escape($dateFrom) . " AND " . $this->db->escape($dateTo);
        }
    
        $exists .= ")";
    
        $this->db->where($exists, null, false);
        $this->db->group_by('c.userid'); // ✅ ensure distinct clients
    
        $query = $this->db->get();
        return $query->num_rows();
    }
    /**
     * Get total tickets count
     */
    public function get_tickets_count($staffId = null, $dateFrom = null, $dateTo = null)
    {
        $this->db->select('c.userid');
        $this->db->from('tblclients c');

        // EXISTS subquery for tickets
        $exists = "EXISTS (
            SELECT 1
            FROM tbltickets t
            WHERE t.userid = c.userid";

        if ($staffId) {
            $exists .= " AND t.admin = " . (int)$staffId;
        }

        if ($dateFrom && $dateTo) {
            $exists .= " AND DATE(t.date) BETWEEN " 
                    . $this->db->escape($dateFrom) . " AND " . $this->db->escape($dateTo);
        }

        $exists .= ")";

        $this->db->where($exists, null, false);
        $this->db->group_by('c.userid'); // ✅ distinct client count

        $query = $this->db->get();
        return $query->num_rows();
    }

    public function engaged_customers($staffId = null, $dateFrom = null, $dateTo = null)
    {
        $this->db->select('c.userid');
        $this->db->from('tblclients c'); // keep consistent
    
        // date conditions
        if (!empty($dateFrom) && !empty($dateTo)) {
            $dateConditionCall     = " AND cl.call_start_time BETWEEN " . $this->db->escape($dateFrom) . " AND " . $this->db->escape($dateTo);
            $dateConditionProposal = " AND DATE(p.datecreated) BETWEEN " . $this->db->escape($dateFrom) . " AND " . $this->db->escape($dateTo);
            $dateConditionReminder = " AND DATE(r.date) BETWEEN " . $this->db->escape($dateFrom) . " AND " . $this->db->escape($dateTo);
            $dateConditionTicket   = " AND DATE(t.date) BETWEEN " . $this->db->escape($dateFrom) . " AND " . $this->db->escape($dateTo);
        } 
    
        // staff filters
        $staffConditionCall     = $staffId ? " AND cl.staffid = " . (int) $staffId : '';
        $staffConditionProposal = $staffId ? " AND p.addedfrom = " . (int) $staffId : '';
        $staffConditionReminder = $staffId ? " AND r.creator = " . (int) $staffId : '';
        $staffConditionTicket   = $staffId ? " AND t.admin = " . (int) $staffId : '';
    
        // EXISTS clauses
        $this->db->where("
            EXISTS (
                SELECT 1 FROM tblcall_logs cl
                WHERE cl.clientid = c.userid
                  AND cl.customer_type = 'customer'
                  {$dateConditionCall}
                  {$staffConditionCall}
            )
            AND EXISTS (
                SELECT 1 FROM tblproposals p
                WHERE p.rel_id = c.userid
                  AND p.rel_type = 'customer'
                  {$dateConditionProposal}
                  {$staffConditionProposal}
            )
            AND EXISTS (
                SELECT 1 FROM tblreminders r
                WHERE r.rel_id = c.userid
                  AND r.rel_type = 'customer'
                  {$dateConditionReminder}
                  {$staffConditionReminder}
            )
            AND EXISTS (
                SELECT 1 FROM tbltickets t
                WHERE t.userid = c.userid
                  {$dateConditionTicket}
                  {$staffConditionTicket}
            )
        ", null, false);
    
        $this->db->group_by('c.userid');  
        $query = $this->db->get();
    
        error_log("Engaged Customers SQL: " . $this->db->last_query()); // debug line
    
        return $query->num_rows();  
    }    
}
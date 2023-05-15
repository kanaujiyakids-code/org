<div class="panel_s">
    <div class="panel-body" style="height: 350px;">
        <p style="font-size: 18px; margin-bottom: 10px;">Leads</p>
        <span style="font-size: 12px; font-weight: bold;">
            Total Open Leads: <?= $total_leads['total'] == 0 ? $total_leads['total'] : '<a href="' . admin_url('leads/lead_summarymw?current_user=' . $current_user->staffid) . '" target="_blank">' . $total_leads['total'] . '</a>'; ?>
        </span><br>
        <span style="font-size: 12px; font-weight: bold;">Lead Value : <?= $total_leads['lead_value_sum']; ?></span>

        <div id="chartContainer" style="height: 200px; width: auto;"></div>

        <script>
            renderLeadsChart(<?= json_encode($dataPoints) ?>);
        </script>
    </div>
</div>

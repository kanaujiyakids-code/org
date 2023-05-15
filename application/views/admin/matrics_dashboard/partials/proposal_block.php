<style>

</style>

<div class="panel_s">
    <div class="panel-body" style="height: 458px;">
        <p style="font-size: 18px; margin-bottom: 10px; font-weight: bold">Proposals- Last 30 Days</p>
        <!-- Summary Table -->
        <table class="table table-bordered text-center">
            <thead>
                <tr>
                    <td style="font-size: 20px;"><?= $proposal_summary['summary']['total']['count'] ?? 0 ?></td>
                    <td style="font-size: 20px;"><?= $proposal_summary['summary']['Won']['count'] ?? 0 ?></td>
                    <td style="font-size: 20px;"><?= $proposal_summary['summary']['Open']['count'] ?? 0 ?></td>
                    <td style="font-size: 20px;"><?= $proposal_summary['summary']['Lost']['count'] ?? 0 ?></td>
                    <td style="font-size: 20px;"><?= $proposal_summary['summary']['Sent']['count'] ?? 0 ?></td>
                    <td style="font-size: 20px;"><?= $proposal_summary['summary']['Draft']['count'] ?? 0 ?></td>
                </tr>
                <tr>
                    <td class="proposal-status-cell" data-status="total" style="color:#007bff; cursor:pointer;">Total</td>
                    <td class="proposal-status-cell" data-status="won" style="color:#28a745; cursor:pointer;">Accepted</td>
                    <td class="proposal-status-cell" data-status="open" style="color:#ffc107; cursor:pointer;">Open</td>
                    <td class="proposal-status-cell" data-status="lost" style="color:#dc3545; cursor:pointer;">Declined</td>
                    <td class="proposal-status-cell" data-status="sent" style="color:#09e2ff; cursor:pointer;">Sent</td>
                    <td class="proposal-status-cell" data-status="draft" style="color:#757981; cursor:pointer;">Draft</td>
                </tr>
                <tr>
                    <td style="font-size: 14px;">₹<?= number_format($proposal_summary['summary']['total']['value'] ?? 0) ?></td>
                    <td style="font-size: 14px;">₹<?= number_format($proposal_summary['summary']['Won']['value'] ?? 0) ?></td>
                    <td style="font-size: 14px;">₹<?= number_format($proposal_summary['summary']['Open']['value'] ?? 0) ?></td>
                    <td style="font-size: 14px;">₹<?= number_format($proposal_summary['summary']['Lost']['value'] ?? 0) ?></td>
                    <td style="font-size: 14px;">₹<?= number_format($proposal_summary['summary']['Sent']['value'] ?? 0) ?></td>
                    <td style="font-size: 14px;">₹<?= number_format($proposal_summary['summary']['Draft']['value'] ?? 0) ?></td>
                </tr>
            </thead>
        </table>

        <!-- Lost Reasons -->
        <?php if (!empty($proposal_summary['lost_reasons'])): ?>
            <h4>Lost Reason</h4>
            <div style="max-height:200px; overflow-y:auto; border:2px solid #dee2e6;">
                <table class="table table-bordered table-striped table-condensed table-fixed">
                    <thead style="position:sticky; top:0; background:#f8f9fa; z-index:1;">
                        <tr>
                            <th>Client</th>
                            <th>Lost Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($proposal_summary['lost_reasons'])): ?>
                            <?php foreach ($proposal_summary['lost_reasons'] as $lost): ?>
                                <tr>
                                    <td><?= htmlspecialchars($lost['proposal_to']); ?></td>
                                    <td><?= htmlspecialchars($lost['reason']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="2" class="text-center">No lost reasons found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>


            
        <?php endif; ?>

    </div>
</div>

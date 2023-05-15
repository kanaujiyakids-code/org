<style>

</style>

<div class="panel_s">
    <div class="panel-body" style="height: 438px;">
        <p style="font-size: 18px; margin-bottom: 10px; font-weight: bold">Leads - Last 30 Days</p>
        <table class="table table-bordered text-center" style="width: 100%; margin-top: 10px;">
        <thead>
            <tr>
                <td style="font-size: 20px;"><?= $summary['total']['count'] ?></td>
                <td style="font-size: 20px;"><?= $summary['customer']['count'] ?></td>
                <td style="font-size: 20px;"><?= $summary['open']['count'] ?></td>
                <td style="font-size: 20px;"><?= $summary['lost']['count'] ?></td>
                <td style="font-size: 20px;"><?= $summary['junk']['count'] ?></td>
            </tr>
            <tr>
                <td class="status-cell" data-status="total" style="color: #007bff; cursor:pointer;">Total</td>       
                <td class="status-cell" data-status="converted" style="color: #28a745; cursor:pointer;">Converted</td>  
                <td class="status-cell" data-status="open" style="color: #ffc107; cursor:pointer;">Open</td>
                <td class="status-cell" data-status="lost" style="color: #dc3545; cursor:pointer;">Lost</td>        
                <td class="status-cell" data-status="junk" style="color: #6c757d; cursor:pointer;">Junk</td>
            </tr>
            <tr>
                <td style="font-size: 16px;">₹<?= number_format($summary['total']['value']) ?></td>
                <td style="font-size: 16px;">₹<?= number_format($summary['customer']['value']) ?></td>
                <td style="font-size: 16px;">₹<?= number_format($summary['open']['value']) ?></td>
                <td style="font-size: 16px;">₹<?= number_format($summary['lost']['value']) ?></td>
                <td style="font-size: 16px;">₹<?= number_format($summary['junk']['value']) ?></td>
            </tr>
        </thead>

        </table>
        <div>
        <i class="fa-solid fa-chart-simple"></i>
            <p style="font-size:14px; margin-bottom:10px; font-weight:bold"> Ratio ≈ <?php
                $a = (int)$summary['total']['count'];       // numerator
                $b = (int)$summary['customer']['count'];    // denominator

                if ($a > 0 && $b > 0) {
                    $ratio = number_format($a / $b, 2); // always 2 decimals
                    echo " 1:{$ratio}";
                } else {
                    echo "Ratio : 0:0";
                }
            ?></p>
            
        </div>

        <div class="mt-4 table-responsive" style="max-height:200px; overflow-y:auto; border:2px solid #dee2e6;">
            <table class="table table-sm table-bordered table-striped table-hover">
                <thead class="table-dark" style="position:sticky; top:0; background:#f8f9fa; z-index:1;">
                    <tr>
                        <th>Source</th>
                        <th>Count</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sources as $src): ?>
                        <tr>
                            <td><?= $src['source_name'] ?></td>
                            <td><?= $src['total'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

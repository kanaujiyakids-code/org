
<div class="panel_s">
                <div class="panel-body" style="height: 350px;">
                    <p style="font-size: 18px; margin-bottom: 10px;">Tasks</p>
                    <?php
                        $total = $tasks['total'] ?? 0;

                        function calc_percent($count, $total) {
                            return $total > 0 ? round(($count / $total) * 100) : 0;
                        }
                    ?>
                    <hr style="margin: 6px 0;">
                    <p style="font-size: 12px;  margin-bottom: 10px;">Not Started : <?= $tasks['not_started'] == 0 ? $tasks['not_started'] : "<a href='" . admin_url('tasks?status=1&staffid='. $current_user->staffid .'') . "' target='_blank'>" . $tasks['not_started'] . "</a>"; ?></p>
                    <div class="progress no-margin progress-bar-mini">
                        <div class="progress-bar progress-bar-danger no-percent-text not-dynamic" role="progressbar" aria-valuenow="<?= calc_percent($tasks['not_started'], $total) ?>" aria-valuemin="0" aria-valuemax="100" style="width: 0%" data-percent="<?= calc_percent($tasks['not_started'], $total) ?>">
                        </div>
                    </div>
                    <p style="margin-top: 8px; font-size: 12px;">Waiting for Feedback : <?= $tasks['waiting_feedback'] == 0 ? $tasks['waiting_feedback'] : "<a href='" . admin_url('tasks?status=2&staffid='. $current_user->staffid .'') . "' target='_blank'>" . $tasks['waiting_feedback'] . "</a>"; ?></p>
                    <div class="progress no-margin progress-bar-mini">
                        <div id="waiting_feedback" class="progress-bar no-percent-text not-dynamic" role="progressbar" aria-valuenow="<?= calc_percent($tasks['waiting_feedback'], $total) ?>" aria-valuemin="0" aria-valuemax="100" style="width: 0%" data-percent="<?= calc_percent($tasks['waiting_feedback'], $total) ?>">
                        </div>
                    </div>
                    <p style="margin-top: 8px; font-size: 12px;">Testing : <?= $tasks['testing'] == 0 ? $tasks['testing'] : "<a href='" . admin_url('tasks?status=3&staffid='. $current_user->staffid .'') . "' target='_blank'>" . $tasks['testing'] . "</a>"; ?></p>
                    <div class="progress no-margin progress-bar-mini">
                        <div class="progress-bar progress-bar-default no-percent-text not-dynamic" role="progressbar" aria-valuenow="<?= calc_percent($tasks['testing'], $total) ?>" aria-valuemin="0" aria-valuemax="100" style="width: 0%" data-percent="<?= calc_percent($tasks['testing'], $total) ?>">
                        </div>
                    </div>
                    <p style="margin-top: 8px; font-size: 12px;">In Progress : <?= $tasks['in_progress'] == 0 ? $tasks['in_progress'] : "<a href='" . admin_url('tasks?status=4&staffid='. $current_user->staffid .'') . "' target='_blank'>" . $tasks['in_progress'] . "</a>"; ?></p>
                    <div class="progress no-margin progress-bar-mini">
                        <div class="progress-bar progress-bar-info no-percent-text not-dynamic" role="progressbar" aria-valuenow="<?= calc_percent($tasks['in_progress'], $total) ?>" aria-valuemin="0" aria-valuemax="100" style="width: 0%" data-percent="<?= calc_percent($tasks['in_progress'], $total) ?>">
                        </div>
                    </div>
                    <p style="margin-top: 8px; font-size: 12px;">Completed : <?= $tasks['completed'] == 0 ? $tasks['completed'] : "<a href='" . admin_url('tasks?status=5&staffid='. $current_user->staffid .'') . "' target='_blank'>" . $tasks['completed'] . "</a>"; ?></p>
                    <div class="progress no-margin progress-bar-mini">
                        <div class="progress-bar progress-bar-success no-percent-text not-dynamic" role="progressbar" aria-valuenow="<?= calc_percent($tasks['completed'], $total) ?>" aria-valuemin="0" aria-valuemax="100" style="width: 0%" data-percent="<?= calc_percent($tasks['completed'], $total) ?>">
                        </div>
                    </div>
                </div>
                </div>

                <script>
$(document).ready(function() {
    $('.progress-bar[data-percent]').each(function() {
        var percent = $(this).data('percent');
        $(this).css('width', percent + '%');
    });
});
</script>

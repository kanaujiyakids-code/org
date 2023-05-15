<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<?php init_head(); ?>

<div id="wrapper">

    <div class="content">

        <div class="row">

        <div class="panel-body">

            <p id="showSlideBox" style="cursor:pointer; color:blue; padding-left:1px; margin:0">Switch Assigned User</p>

        </div>

            <div class="col-md-12 slide-box" style="display: none;">

                <div class="panel_s">

                    <div class="panel-body">

                        <div style="width: 200px;">

                        <?php echo render_select('view_assigned', $staff, array('staffid', array('firstname','lastname')), '', $selected_staffid, array('data-width'=>'100%','data-none-selected-text'=>_l('leads_dt_assigned'), 'id' => 'view_assigned'), array(), 'no-mbot'); ?>

                        </div>

                    </div>

                </div>

            </div>



            <!-- Task Panel -->

            <div id="task-container" class="col-md-3">

                <?php $this->load->view('admin/dashboard/partials/task_block', ['tasks' => $tasks, 'current_user' => $current_user]); ?>

            </div>



            <!-- Leads Panel -->

            <div id="leads-container" class="col-md-6">

                <?php $this->load->view('admin/dashboard/partials/leads_block', ['total_leads' => $total_leads, 'dataPoints' =>$dataPoints, 'current_user' => $current_user]); ?>

            </div>



            <!-- Proposals Panel -->

            <div id="proposal-container" class="col-md-3">

                <?php $this->load->view('admin/dashboard/partials/proposal_block', ['tasks' => $tasks, 'current_user' => $current_user]); ?>

            </div>

 

            <!-- Reminders Panel -->

            <div class="col-md-7">

                <div class="panel_s" style="height: 300px; overflow-y: auto; overflow-x: hidden; white-space: normal; word-wrap: break-word;">

                    <div class="panel-body" >

                    <p style="font-size: 18px;">Reminders</p>

                    <input type="hidden" name="current_user" value="<?php echo get_staff_user_id() ?>" id="current_user">

                        <?php foreach ($rel_type as $type): ?>

                            <h4><?= ucfirst($type['rel_type']) ?></h4>

                                <?php

                                echo render_datatable([

                                    _l('reminder_related'),

                                    _l('reminder_description'),

                                    _l('reminder_date'),

                                    _l('reminder_staff'),

                                    _l('reminder_is_notified'),

                                    _l('clients/leads'),

                                    _l('proposal_subject'),

                                    _l('creator'),

                                ], 'reminders_' . $type['rel_type']); 

                                ?>

                        <?php endforeach; ?>

                    </div>

                </div>

            </div>



            <!-- Onsite Visit Panel -->

            <div class="col-md-5">

                <div class="panel_s" style="height: 300px; overflow-y: auto;">

                    <div class="panel-body"> 

                    <p style="font-size: 18px;">Onsite Visit</p>

                        <input type="hidden" id="current_user" name="current_user" value="<?php echo get_staff_user_id(); ?>">



                    <?php



                        $table_data = array(

                            '#',

                            'Subject',

                            'Tags',

                            'Departments',

                            'Services',

                            'Contact',

                            'Status',

                            'Priority',

                            'Create',

                            'Last Reply',

                            'Last Reply By',

                            'Feedback',

                            'How To Rate Of COmmunication?',

                            'How To Rate Of Understanding Issue?',

                            'How To Rate Of Tally Support?',

                            'Remark',

                        );



                        $custom_fields = get_custom_fields('proposals',array('show_on_table'=>1));



                        foreach($custom_fields as $field){



                        array_push($table_data,$field['name']);



                        }



                        render_datatable($table_data,'support_team',



                        array('customizable-table'),



                        array(



                        'id'=>'table-support_team',



                        'data-last-order-identifier'=>'support_team',



                        'data-default-order'=>get_table_last_order('support_team'),



                        ));



                    ?>

                    </div>

                </div>

            </div>



            <!-- Calendar Panel -->

            <div class="col-md-12">

                <div class="panel_s">

                <div class="widget" id="widget-calendar" data-name="<?php echo _l('calendar'); ?>">

                    <div class="panel_s" id="panel_s">

                    <div class="panel-body">

                        <?php $this->load->view('admin/utilities/calendar_filters'); ?>

                        <div id="calendar"></div>

                    </div>

                    </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<?php init_tail(); ?>

<script src="https://cdn.canvasjs.com/canvasjs.min.js"></script>

<script>

// Get staff ID from URL or fallback to default

let staffIdParam = getQueryParam('staff_id');

let staffId = staffIdParam ? parseInt(staffIdParam) : <?php echo get_staff_user_id(); ?>;

if (staffId) {

        $('#view_assigned').val(staffId).trigger('change.select');

    }



var calendarEl = document.getElementById('calendar');

var calendar = new FullCalendar.Calendar(calendarEl, {

  initialView: 'dayGridMonth',

  events: {

    url: '<?= admin_url("utilities/get_calendar_data") ?>',

    method: 'GET',

    extraParams: function() {

      return {

        staff_id: staffId

      };

    }

  }

});

calendar.render();



// Dropdown change

$('#view_assigned').on('change', function () {

    const selectedStaff = $(this).val();

    if (selectedStaff) {

        // Update staffId

        staffId = selectedStaff;



        // Update URL without reloading

        const newUrl = window.location.pathname + '?staff_id=' + selectedStaff;

        window.history.replaceState(null, '', newUrl);



        // Refetch calendar events with new staff_id

        calendar.refetchEvents();

    }

});



// Get query param helper





$('#view_assigned').on('change', function() {



    // Update the calendar content (if you use a partial view)

    $.ajax({

        url: '<?= admin_url("utilities/load_calendar_by_staff") ?>/' + staffId,

        type: 'GET',

        success: function(response) {

            $('#calendar').html(response);



            // Re-initialize FullCalendar if the whole div was reloaded

            initializeCalendar(); // assuming this function wraps the calendar setup

        }

    });



    // OR just refetch events without reloading view:

    calendar.refetchEvents(); // If calendar is already initialized

});



$(document).ready(function () {

    initializeCalendar(staffId);



    $('#view_assigned').on('change', function () {

        staffId = $(this).val();

        if (staffId) {

            // Update calendar events without reloading the page

            calendar.removeAllEvents(); // optional: clear existing events

            calendar.refetchEvents();   // this will call get_calendar_data with updated staff_id

        }

    });

});





$(function () {

    function loadTasks(staffId) {

        $.ajax({

            url: '<?= admin_url('dashboard/get_tasks_by_staff') ?>',

            type: 'GET',

            data: { staff_id: staffId },

            success: function (response) {

                $('#task-container').html(response);

            },

            error: function () {

                alert('Error loading task data.');

            }

        });

    }



    // Initial load (once)

    var initialStaffId = $('#view_assigned').val();

    if (!initialStaffId) {

        initialStaffId = <?= get_staff_user_id(); ?>;

    }

    loadTasks(initialStaffId);



    // On dropdown change

    $('#view_assigned').on('change', function () {

        var staffId = $(this).val();

        if (!staffId) {

            staffId = <?= get_staff_user_id(); ?>;

        }

        loadTasks(staffId);

    });

});



$(function () {

    function loadLeads(staffId) {

        $.ajax({

            url: '<?= admin_url('dashboard/get_leads_by_staff') ?>',

            type: 'GET',

            data: { staff_id: staffId },

            success: function (response) {

                $('#leads-container').html(response);

            },

            error: function () {

                alert('Error loading task data.');

            }

        });

    }



    // Initial load (once)

    var initialStaffId = $('#view_assigned').val();

    if (!initialStaffId) {

        initialStaffId = <?= get_staff_user_id(); ?>;

    }

    loadLeads(initialStaffId);



    // On dropdown change

    $('#view_assigned').on('change', function () {

        var staffId = $(this).val();

        if (!staffId) {

            staffId = <?= get_staff_user_id(); ?>;

        }

        loadLeads(staffId);

    });

});





$(function () {

    function loadProposal(staffId) {

        $.ajax({

            url: '<?= admin_url('dashboard/get_proposal_by_staff') ?>',

            type: 'GET',

            data: { staff_id: staffId },

            success: function (response) {

                $('#proposal-container').html(response);

            },

            error: function () {

                alert('Error loading task data.');

            }

        });

    }



    // Initial load (once)

    var initialStaffId = $('#view_assigned').val();

    if (!initialStaffId) {

        initialStaffId = <?= get_staff_user_id(); ?>;

    }

    loadProposal(initialStaffId);



    // On dropdown change

    $('#view_assigned').on('change', function () {

        var staffId = $(this).val();

        if (!staffId) {

            staffId = <?= get_staff_user_id(); ?>;

        }

        loadProposal(staffId);

    });

});



function renderLeadsChart(dataPoints) {

    var chart = new CanvasJS.Chart("chartContainer", {

        animationEnabled: true,

        data: [{

            type: "pie",

            yValueFormatString: "#,##0\"\"",

            indexLabel: "{label} ({y})",

            dataPoints: dataPoints

        }]

    });

    chart.render();

}



// Call it once for initial render:

renderLeadsChart(<?= json_encode($dataPoints, JSON_NUMERIC_CHECK); ?>);





$(function () {
    $('input[name="current_user"]').val(staffId);

    // Now use the updated hidden input in CustomersServerParams
    var CustomersServerParams = {
        "current_user": 'input[name="current_user"]'
    };
    console.log($('input[name="current_user"]').val(staffId));
    // Store table APIs
    var tables = {};

    <?php foreach ($rel_type as $type): ?>
        tables['<?= $type['rel_type'] ?>'] = initDataTable(
            '.table-reminders_<?= $type['rel_type'] ?>',
            admin_url + 'misc/t_reminders_<?= $type['rel_type'] ?>',
            undefined,
            undefined,
            CustomersServerParams,
            []
        );
    <?php endforeach; ?>

    // On dropdown change, update hidden input and reload all tables
    $('#view_assigned').on('change', function () {
        var staffId = $(this).val() || <?= get_staff_user_id(); ?>;
        $('input[name="current_user"]').val(staffId);

        // Reload each initialized table
        Object.keys(tables).forEach(function (key) {
            tables[key].ajax.reload();
        });
    });
});





$(function () {

    // Use a function so current_user is dynamically read from the hidden input

    var CustomersServerParams = {

        "current_user": 'input[name="current_user"]'

        };





    // Initialize and store the DataTable instance

    var supportTeamTable = initDataTable(

        '.table-support_team',

        admin_url + 'support_teams/table5',

        ['undefined'],

        ['undefined'],

        CustomersServerParams,

        []

    );



    // Reload table when staff is changed

    $('#view_assigned').on('change', function () {

        var staffId = $(this).val() || <?= get_staff_user_id(); ?>;

        $('input[name="current_user"]').val(staffId);

        supportTeamTable.ajax.reload();

    });

});





$(function(){

    let current_user = $('#current_user').val();



    $.ajax({

        url: "<?php echo admin_url('dashboard/index') ?>",

        type: 'POST',

        data: { current_user: current_user },

        success: function(response) {

            // console.log('Response:', response);

        },

        error: function(xhr, status, error) {

            console.error('AJAX Error:', error);

        }

    });

});





$('#showSlideBox').on('click', function() {

    $('.slide-box').slideToggle();

});





function getQueryParam(param) {

    const urlParams = new URLSearchParams(window.location.search);

    return urlParams.get(param);

}





</script>
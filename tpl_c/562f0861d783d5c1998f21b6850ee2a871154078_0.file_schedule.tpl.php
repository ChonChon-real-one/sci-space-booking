<?php
/* Smarty version 5.6.0, created on 2025-11-17 15:30:45
  from 'file:Schedule/schedule.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b319510c4e7_13480993',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '562f0861d783d5c1998f21b6850ee2a871154078' => 
    array (
      0 => 'Schedule/schedule.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:globalheader.tpl' => 1,
    'file:Schedule/schedule-reservations-grid.tpl' => 1,
    'file:javascript-includes.tpl' => 1,
    'file:globalfooter.tpl' => 1,
  ),
))) {
function content_691b319510c4e7_13480993 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Schedule';
$_smarty_tpl->getSmarty()->getRuntime('TplFunction')->registerTplFunctions($_smarty_tpl, array (
  'displayPastTime' => 
  array (
    'compiled_filepath' => 'C:\\xampp\\htdocs\\app\\tpl_c\\562f0861d783d5c1998f21b6850ee2a871154078_0.file_schedule.tpl.php',
    'uid' => '562f0861d783d5c1998f21b6850ee2a871154078',
    'call_name' => 'smarty_template_function_displayPastTime_663651327691b319508e742_87261751',
  ),
  'displayReservable' => 
  array (
    'compiled_filepath' => 'C:\\xampp\\htdocs\\app\\tpl_c\\562f0861d783d5c1998f21b6850ee2a871154078_0.file_schedule.tpl.php',
    'uid' => '562f0861d783d5c1998f21b6850ee2a871154078',
    'call_name' => 'smarty_template_function_displayReservable_663651327691b319508e742_87261751',
  ),
  'displayRestricted' => 
  array (
    'compiled_filepath' => 'C:\\xampp\\htdocs\\app\\tpl_c\\562f0861d783d5c1998f21b6850ee2a871154078_0.file_schedule.tpl.php',
    'uid' => '562f0861d783d5c1998f21b6850ee2a871154078',
    'call_name' => 'smarty_template_function_displayRestricted_663651327691b319508e742_87261751',
  ),
  'displayUnreservable' => 
  array (
    'compiled_filepath' => 'C:\\xampp\\htdocs\\app\\tpl_c\\562f0861d783d5c1998f21b6850ee2a871154078_0.file_schedule.tpl.php',
    'uid' => '562f0861d783d5c1998f21b6850ee2a871154078',
    'call_name' => 'smarty_template_function_displayUnreservable_663651327691b319508e742_87261751',
  ),
  'displaySlot' => 
  array (
    'compiled_filepath' => 'C:\\xampp\\htdocs\\app\\tpl_c\\562f0861d783d5c1998f21b6850ee2a871154078_0.file_schedule.tpl.php',
    'uid' => '562f0861d783d5c1998f21b6850ee2a871154078',
    'call_name' => 'smarty_template_function_displaySlot_663651327691b319508e742_87261751',
  ),
));
$_smarty_tpl->getInheritance()->init($_smarty_tpl, false);
?>
<!-- tpl/Schedule/schedule.tpl -->












<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_746715609691b31950c1e30_20939752', "header");
?>


<div id="page-schedule">
    <?php $_smarty_tpl->assign('startTime', $_smarty_tpl->getSmarty()->getModifierCallback('microtime')(true), false, NULL);?>

    <?php if ((true && ($_smarty_tpl->hasVariable('ShowResourceWarning') && null !== ($_smarty_tpl->getValue('ShowResourceWarning') ?? null))) && $_smarty_tpl->getValue('ShowResourceWarning')) {?>
        <div class="alert alert-warning no-resource-warning"><i class="bi bi-exclamation-triangle-fill"></i>
            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'NoResources'), $_smarty_tpl);?>

            <a class="alert-link" href="admin/manage_resources.php"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AddResource'), $_smarty_tpl);?>
</a>
    </div> <?php }?>

    <?php if ($_smarty_tpl->getValue('CanViewAdmin')) {?>
        <div id="slow-schedule-warning" class="alert alert-warning d-flex align-items-center d-none" role="alert">
            <div>
                <p>We noticed this page is taking a long time to load. To speed ths page up, try
                    reducing the number of <a class="alert-link" href="admin/manage_resources.php">resources</a> on this
                    schedule or
                    reducing the number of <a class="alert-link" href="admin/manage_schedules.php">days</a> being shown.
                </p>
                <p class="mb-0">
                    This page is taking <span id="warning-time"></span> seconds to load
                    <span id="warning-resources"></span> resources for <span id="warning-days"></span> days.
                    <button type="button" class="close close-forever btn btn-link alert-link"
                        aria-label="Do not show again">
                        <span aria-hidden="true">Do not show again</span>
                    </button>
                </p>
            </div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php }?>

    <?php if ($_smarty_tpl->getValue('IsAccessible')) {?>
        <div id="defaultSetMessage" class="alert alert-success d-none">
            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'DefaultScheduleSet'), $_smarty_tpl);?>

        </div>
        <?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_267050358691b31950cbe43_05266844', "schedule_control");
?>


        <?php if ((true && ($_smarty_tpl->hasVariable('ScheduleAvailabilityEarly') && null !== ($_smarty_tpl->getValue('ScheduleAvailabilityEarly') ?? null))) && $_smarty_tpl->getValue('ScheduleAvailabilityEarly')) {?>
            <div class="alert alert-warning text-center">
                <i class="bi bi-exclamation-triangle-fill"></i> <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ScheduleAvailabilityEarly'), $_smarty_tpl);?>

                <a href="#" class="change-date alert-link" data-year="<?php echo $_smarty_tpl->getValue('ScheduleAvailabilityStart')->Year();?>
"
                    data-month="<?php echo $_smarty_tpl->getValue('ScheduleAvailabilityStart')->Month();?>
" data-day="<?php echo $_smarty_tpl->getValue('ScheduleAvailabilityStart')->Day();?>
">
                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('format_date')->handle(array('date'=>$_smarty_tpl->getValue('ScheduleAvailabilityStart'),'timezone'=>$_smarty_tpl->getValue('timezone')), $_smarty_tpl);?>

                </a> -
                <a href="#" class="change-date alert-link" data-year="<?php echo $_smarty_tpl->getValue('ScheduleAvailabilityEnd')->Year();?>
"
                    data-month="<?php echo $_smarty_tpl->getValue('ScheduleAvailabilityEnd')->Month();?>
" data-day="<?php echo $_smarty_tpl->getValue('ScheduleAvailabilityEnd')->Day();?>
">
                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('format_date')->handle(array('date'=>$_smarty_tpl->getValue('ScheduleAvailabilityEnd'),'timezone'=>$_smarty_tpl->getValue('timezone')), $_smarty_tpl);?>

                </a>
            </div>
        <?php }?>

        <?php if ((true && ($_smarty_tpl->hasVariable('ScheduleAvailabilityLate') && null !== ($_smarty_tpl->getValue('ScheduleAvailabilityLate') ?? null))) && $_smarty_tpl->getValue('ScheduleAvailabilityLate')) {?>
            <div class="alert alert-warning text-center">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ScheduleAvailabilityLate'), $_smarty_tpl);?>

                <a href="#" class="change-date alert-link" data-year="<?php echo $_smarty_tpl->getValue('ScheduleAvailabilityStart')->Year();?>
"
                    data-month="<?php echo $_smarty_tpl->getValue('ScheduleAvailabilityStart')->Month();?>
" data-day="<?php echo $_smarty_tpl->getValue('ScheduleAvailabilityStart')->Day();?>
">
                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('format_date')->handle(array('date'=>$_smarty_tpl->getValue('ScheduleAvailabilityStart'),'timezone'=>$_smarty_tpl->getValue('timezone')), $_smarty_tpl);?>

                </a> -
                <a href="#" class="change-date alert-link" data-year="<?php echo $_smarty_tpl->getValue('ScheduleAvailabilityEnd')->Year();?>
"
                    data-month="<?php echo $_smarty_tpl->getValue('ScheduleAvailabilityEnd')->Month();?>
" data-day="<?php echo $_smarty_tpl->getValue('ScheduleAvailabilityEnd')->Day();?>
">
                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('format_date')->handle(array('date'=>$_smarty_tpl->getValue('ScheduleAvailabilityEnd'),'timezone'=>$_smarty_tpl->getValue('timezone')), $_smarty_tpl);?>

                </a>
            </div>
        <?php }?>

        <?php if (!(true && ($_smarty_tpl->hasVariable('HideSchedule') && null !== ($_smarty_tpl->getValue('HideSchedule') ?? null))) || !$_smarty_tpl->getValue('HideSchedule')) {?>
            <?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_1180233667691b31950e9a38_17522217', "legend");
?>


            <div>
                <a href="#" title="Show Reservation Filter" class="toggle-sidebar link-primary"><i
                        class="bi bi-funnel-fill me-1"></i><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceFilter'), $_smarty_tpl);?>

                    <i id="restore-sidebar" class="bi bi-chevron-double-right"></i></a>
            </div>
            <div class="row g-2">
                <div id="reservations-left" class="col-md-2 col-sm-12">
                    <div class="card h-100">
                        <div
                            class="reservations-left-header card-header d-flex justify-content-between align-items-center px-3 py-2">
                            <h5 class="card-title text-center mb-0"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Filter'), $_smarty_tpl);?>
</h5>
                            <a href="#" class="toggle-sidebar link-primary" title="Hide Reservation Filter">
                                <i class="bi bi-x-circle-fill"></i>
                                <span class="visually-hidden">Hide Reservation Filter</span>
                            </a>
                        </div>

                        <div class="reservations-left-content card-body">
                            <form method="get" role="form" id="advancedFilter">

                                <?php if ($_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('ResourceAttributes'))+$_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('ResourceTypeAttributes')) > 5) {?>
                                    <div>
                                        <input type="submit" value="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Filter'), $_smarty_tpl);?>
" class="btn btn-primary btn-sm"
                                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'SUBMIT'), $_smarty_tpl);?>
 />
                                    </div>
                                <?php }?>

                                <div>
                                                                        <div id="resourceGroups"></div>
                                </div>

                                <div id="resettable">
                                    <?php if ($_smarty_tpl->getValue('CanViewUsers')) {?>
                                        <div class="form-group mb-2">
                                            <label for="ownerFilter" class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Owner'), $_smarty_tpl);?>
</label>
                                            <input type='search' id='ownerFilter' class="form-control form-control-sm search"
                                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'OWNER_TEXT'), $_smarty_tpl);?>
 value="<?php if ((true && ($_smarty_tpl->hasVariable('OwnerText') && null !== ($_smarty_tpl->getValue('OwnerText') ?? null)))) {
echo $_smarty_tpl->getValue('OwnerText');
}?>" />
                                            <input <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'USER_ID'), $_smarty_tpl);?>
 id="ownerId" type="hidden" value="<?php echo $_smarty_tpl->getValue('OwnerId');?>
" />
                                            <span class="searchclear searchclear-label" ref="ownerFilter,ownerId"></span>
                                        </div>
                                        <?php if ($_smarty_tpl->getValue('AllowParticipation')) {?>
                                            <div class="form-group mb-2">
                                                <label for="participantFilter" class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Participant'), $_smarty_tpl);?>
</label>
                                                <input type='search' id='participantFilter' class="form-control form-control-sm search"
                                                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'PARTICIPANT_TEXT'), $_smarty_tpl);?>

                                                    value="<?php if ((true && ($_smarty_tpl->hasVariable('ParticipantText') && null !== ($_smarty_tpl->getValue('ParticipantText') ?? null)))) {
echo $_smarty_tpl->getValue('ParticipantText');
}?>" />
                                                <input <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'PARTICIPANT_ID'), $_smarty_tpl);?>
 id="participantId" type="hidden"
                                                    value="<?php echo $_smarty_tpl->getValue('ParticipantId');?>
" />
                                                <span class="searchclear searchclear-label"
                                                    ref="participantFilter,participantId"></span>
                                            </div>
                                        <?php }?>
                                    <?php }?>
                                    <div class="form-group mb-2">
                                        <label for="maxCapactiy" class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'MinimumCapacity'), $_smarty_tpl);?>
</label>
                                        <input type='number' min='0' id='maxCapactiy' size='5' maxlength='5'
                                            class="form-control form-control-sm" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'MAX_PARTICIPANTS'), $_smarty_tpl);?>

                                            value="<?php echo $_smarty_tpl->getValue('MaxParticipantsFilter');?>
" />
                                    </div>

                                    <div class="form-group mb-2">
                                        <label for="resourceType" class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceType'), $_smarty_tpl);?>
</label>
                                        <select id="resourceType" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'RESOURCE_TYPE_ID'), $_smarty_tpl);?>

                                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'RESOURCE_TYPE_ID'), $_smarty_tpl);?>
 class="form-select form-control-sm">
                                            <option value="">- <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'All'), $_smarty_tpl);?>
 -</option>
                                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('object_html_options')->handle(array('options'=>$_smarty_tpl->getValue('ResourceTypes'),'label'=>'Name','key'=>'Id','selected'=>$_smarty_tpl->getValue('ResourceTypeIdFilter')), $_smarty_tpl);?>

                                        </select>
                                    </div>

                                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('ResourceAttributes'), 'attribute');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('attribute')->value) {
$foreach1DoElse = false;
?>
                                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"AttributeControl",'attribute'=>$_smarty_tpl->getValue('attribute'),'align'=>'vertical','searchmode'=>true,'namePrefix'=>'r','inputClass'=>"form-control-sm",'class'=>"customAttribute  mb-2"), $_smarty_tpl);?>

                                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>

                                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('ResourceTypeAttributes'), 'attribute');
$foreach2DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('attribute')->value) {
$foreach2DoElse = false;
?>
                                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"AttributeControl",'attribute'=>$_smarty_tpl->getValue('attribute'),'align'=>'vertical','searchmode'=>true,'namePrefix'=>'rt','inputClass'=>"form-control-sm",'class'=>"customAttribute mb-2"), $_smarty_tpl);?>

                                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>

                                    <div class="d-grid gap-2">
                                        <button type="submit" class="btn btn-primary btn-block btn-sm"
                                            value="submit"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Filter'), $_smarty_tpl);?>
</button>
                                        <button id="show_all_resources" type="button"
                                            class="btn btn-outline-secondary btn-sm"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ClearFilter'), $_smarty_tpl);?>
</button>
                                    </div>
                                </div>

                                <input type="hidden" name="sid" value="<?php echo $_smarty_tpl->getValue('ScheduleId');?>
" />
                                <input type="hidden" name="sds"
                                    value="<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('SpecificDates'), 'd');
$foreach3DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('d')->value) {
$foreach3DoElse = false;
echo $_smarty_tpl->getValue('d')->Format('Y-m-d');?>
,<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>" />
                                <input type="hidden" name="sd" value="<?php echo $_smarty_tpl->getValue('DisplayDates')->GetBegin()->Format('Y-m-d');?>
" />
                                <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'SUBMIT'), $_smarty_tpl);?>
 value="true" />
                                <input type="hidden" name="clearFilter" id="clearFilter" value="0" />
                            </form>
                        </div>
                    </div>
                </div>

                <div id="reservations" class="col-md-10 col-sm-12">
                    <?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_1343054818691b31950f5ca3_41624907', "reservations");
?>

                </div>
            </div>
        <?php }?>
    <?php } else { ?>
        <div class="error"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'NoResourcePermission'), $_smarty_tpl);?>
</div>
    <?php }?>

    <input type="hidden" value="<?php echo $_smarty_tpl->getValue('ScheduleId');?>
" id="scheduleId" />

    <div class="mt-2">
        <?php echo $_smarty_tpl->getSmarty()->getRuntime('Capture')->getBuffer($_smarty_tpl, 'date_navigation');?>

    </div>
    <?php $_smarty_tpl->assign('endTime', $_smarty_tpl->getSmarty()->getModifierCallback('microtime')(true), false, NULL);?>

</div>

<form id="moveReservationForm">
    <input id="moveReferenceNumber" type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'REFERENCE_NUMBER'), $_smarty_tpl);?>
 />
    <input id="moveStartDate" type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'BEGIN_DATE'), $_smarty_tpl);?>
 />
    <input id="moveResourceId" type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'RESOURCE_ID'), $_smarty_tpl);?>
 />
    <input id="moveSourceResourceId" type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'ORIGINAL_RESOURCE_ID'), $_smarty_tpl);?>
 />
    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('csrf_token')->handle(array(), $_smarty_tpl);?>

</form>


<form id="fetchReservationsForm">
    <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'BEGIN_DATE'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('FirstDate'),'key'=>'system'), $_smarty_tpl);?>
" />
    <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'END_DATE'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('LastDate'),'key'=>'system'), $_smarty_tpl);?>
" />
    <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'SCHEDULE_ID'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('ScheduleId');?>
" />
    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('SpecificDates'), 'd');
$foreach4DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('d')->value) {
$foreach4DoElse = false;
?>
        <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'SPECIFIC_DATES','multi'=>true), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('d'),'key'=>'system'), $_smarty_tpl);?>
" />
    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
    <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'MIN_CAPACITY'), $_smarty_tpl);?>
 value="<?php if ((true && ($_smarty_tpl->hasVariable('MinCapacityFilter') && null !== ($_smarty_tpl->getValue('MinCapacityFilter') ?? null)))) {
echo $_smarty_tpl->getValue('MinCapacityFilter');
}?>" />
    <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'RESOURCE_TYPE_ID'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('ResourceTypeIdFilter');?>
" />
    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('ResourceAttributes'), 'attribute');
$foreach5DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('attribute')->value) {
$foreach5DoElse = false;
?>
        <input type="hidden" name="RESOURCE_ATTRIBUTE_ID[<?php echo $_smarty_tpl->getValue('attribute')->Id();?>
]" value="<?php echo $_smarty_tpl->getValue('attribute')->Value();?>
" />
    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('ResourceTypeAttributes'), 'attribute');
$foreach6DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('attribute')->value) {
$foreach6DoElse = false;
?>
        <input type="hidden" name="RESOURCE_TYPE_ATTRIBUTE_ID[<?php echo $_smarty_tpl->getValue('attribute')->Id();?>
]" value="<?php echo $_smarty_tpl->getValue('attribute')->Value();?>
" />
    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('ResourceIds'), 'id');
$foreach7DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('id')->value) {
$foreach7DoElse = false;
?>
        <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'RESOURCE_ID','multi'=>true), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('id');?>
" />
    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
    <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'USER_ID'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('UserIdFilter');?>
" />
    <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'PARTICIPANT_ID'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('ParticipantIdFilter');?>
" />
    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('csrf_token')->handle(array(), $_smarty_tpl);?>

</form>

<div id="loading-schedule" class="d-none">Loading reservations...</div>

<?php $_smarty_tpl->renderSubTemplate("file:javascript-includes.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('Qtip'=>true,'Select2'=>true,'Clear'=>true,'DatePicker'=>true), (int) 0, $_smarty_current_dir);
?>

<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_718285615691b31950ffc32_71425789', "scripts-before");
?>


<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/html2canvas.min.js"), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/moment.min.js"), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"schedule.js"), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"resourcePopup.js"), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/tree.jquery.js"), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/jquery.cookie.js"), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"autocomplete.js"), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"ajax-helpers.js"), $_smarty_tpl);?>

<?php echo '<script'; ?>
 type="text/javascript">
    let resourceMaxConcurrentReservations = {};
    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Resources'), 'r');
$foreach8DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('r')->value) {
$foreach8DoElse = false;
?>
        resourceMaxConcurrentReservations[<?php echo $_smarty_tpl->getValue('r')->GetId();?>
] = <?php echo $_smarty_tpl->getValue('r')->MaxConcurrentReservations;?>
;
    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>


    const scheduleOpts = {
        reservationUrlTemplate: "<?php echo $_smarty_tpl->getValue('Path');
echo Pages::RESERVATION;?>
?<?php echo QueryStringKeys::REFERENCE_NUMBER;?>
=[referenceNumber]",
        summaryPopupUrl: "<?php echo $_smarty_tpl->getValue('Path');?>
ajax/respopup.php",
        setDefaultScheduleUrl: "<?php echo $_smarty_tpl->getValue('Path');
echo Pages::PROFILE;?>
?action=changeDefaultSchedule&<?php echo QueryStringKeys::SCHEDULE_ID;?>
=[scheduleId]",
        cookieName: "<?php echo $_smarty_tpl->getValue('CookieName');?>
",
        scheduleId: "<?php echo strtr((string)$_smarty_tpl->getValue('ScheduleId'), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
",
        scriptUrl: '<?php echo $_smarty_tpl->getValue('ScriptUrl');?>
',
        selectedResources: [<?php echo $_smarty_tpl->getSmarty()->getModifierCallback('join')($_smarty_tpl->getValue('ResourceIds'),',');?>
],
        specificDates: [<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('SpecificDates'), 'd');
$foreach9DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('d')->value) {
$foreach9DoElse = false;
?>'<?php echo $_smarty_tpl->getValue('d')->Format('Y-m-d');?>
',<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>],
        updateReservationUrl: "<?php echo $_smarty_tpl->getValue('Path');?>
ajax/reservation_move.php",
        lockTableHead: "<?php if ((true && ($_smarty_tpl->hasVariable('LockTableHead') && null !== ($_smarty_tpl->getValue('LockTableHead') ?? null)))) {
echo $_smarty_tpl->getValue('LockTableHead');
}?>",
        disableSelectable: "<?php echo $_smarty_tpl->getValue('IsMobile');?>
",
        reservationLoadUrl: "<?php echo $_smarty_tpl->getValue('Path');
echo Pages::SCHEDULE;?>
?<?php echo QueryStringKeys::DATA_REQUEST;?>
=reservations",
        scheduleStyle: "<?php echo $_smarty_tpl->getValue('ScheduleStyle');?>
",
        midnightLabel: "<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>Date::Now()->GetDate(),'key'=>'period_time'), $_smarty_tpl);?>
",
        isMobileView: "<?php echo $_smarty_tpl->getValue('IsMobile') && !$_smarty_tpl->getValue('IsTablet');?>
",
        newLabel: "<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'New'), $_smarty_tpl);?>
",
        updatedLabel: "<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Updated'), $_smarty_tpl);?>
",
        isReservable: 1,
        autocompleteUrl: "<?php echo $_smarty_tpl->getValue('Path');?>
ajax/autocomplete.php?type=<?php echo AutoCompleteType::User;?>
",
        fastReservationLoad: "<?php echo $_smarty_tpl->getValue('FastReservationLoad');?>
",
        resourceMaxConcurrentReservations,
        autoScrollToday: <?php echo json_encode($_smarty_tpl->getValue('AutoScrollToday'));?>
,
    };

    const resourceOrder = [];
    let resourceIndex = 0;
    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Resources'), 'r');
$foreach10DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('r')->value) {
$foreach10DoElse = false;
?>
        resourceOrder[<?php echo $_smarty_tpl->getValue('r')->GetId();?>
] = resourceIndex++;
    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
    scheduleOpts.resourceOrder = resourceOrder;

    <?php if ($_smarty_tpl->getValue('LoadViewOnly')) {?>
        scheduleOpts.reservationUrlTemplate = "view-reservation.php?<?php echo QueryStringKeys::REFERENCE_NUMBER;?>
=[referenceNumber]";
        scheduleOpts.reservationLoadUrl = "<?php echo $_smarty_tpl->getValue('Path');
echo Pages::VIEW_SCHEDULE;?>
?<?php echo QueryStringKeys::DATA_REQUEST;?>
=reservations";
        scheduleOpts.isReservable = <?php if ($_smarty_tpl->getValue('AllowGuestBooking')) {?>1<?php } else { ?>0<?php }?>;
    <?php }?>

    $(document).ready(function() {
        const schedule = new Schedule(scheduleOpts, <?php echo $_smarty_tpl->getValue('ResourceGroupsAsJson');?>
);
        schedule.init();
    });

    $('#schedules').select2({
        width: 'resolve'
    });
<?php echo '</script'; ?>
>

<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_431214766691b319510a0f3_29833002', "scripts-after");
?>



<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"DatePickerSetupControl",'ControlId'=>'datepicker','HasTimepicker'=>false,'Inline'=>true,'DefaultDate'=>$_smarty_tpl->getValue('FirstDate'),'NumberOfMonths'=>$_smarty_tpl->getValue('PopupMonths'),'ShowButtonPanel'=>'true','OnSelect'=>'dpDateChanged','FirstDay'=>$_smarty_tpl->getValue('FirstWeekday')), $_smarty_tpl);?>


<?php $_smarty_tpl->renderSubTemplate('file:globalfooter.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
/* smarty_template_function_displayPastTime_663651327691b319508e742_87261751 */
if (!function_exists('smarty_template_function_displayPastTime_663651327691b319508e742_87261751')) {
function smarty_template_function_displayPastTime_663651327691b319508e742_87261751(\Smarty\Template $_smarty_tpl,$params) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Schedule';
$params = array_merge(array('name'=>'displayPastTime'), $params);
foreach ($params as $key => $value) {
$_smarty_tpl->assign($key, $value);
}
?>

    <td ref="<?php echo $_smarty_tpl->getValue('SlotRef');?>
" class="pasttime slot" data-href="<?php echo $_smarty_tpl->getValue('Href');?>
"
        data-start="<?php echo rawurlencode((string)$_smarty_tpl->getValue('Slot')->BeginDate()->Format('Y-m-d H:i:s'));?>
"
        data-end="<?php echo rawurlencode((string)$_smarty_tpl->getValue('Slot')->EndDate()->Format('Y-m-d H:i:s'));?>
" data-min="<?php echo $_smarty_tpl->getValue('Slot')->BeginDate()->Timestamp();?>
"
        data-max="<?php echo $_smarty_tpl->getValue('Slot')->EndDate()->Timestamp();?>
" data-resourceId="<?php echo $_smarty_tpl->getValue('ResourceId');?>
">&nbsp;
    </td>
<?php
}}
/*/ smarty_template_function_displayPastTime_663651327691b319508e742_87261751 */
/* smarty_template_function_displayReservable_663651327691b319508e742_87261751 */
if (!function_exists('smarty_template_function_displayReservable_663651327691b319508e742_87261751')) {
function smarty_template_function_displayReservable_663651327691b319508e742_87261751(\Smarty\Template $_smarty_tpl,$params) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Schedule';
$params = array_merge(array('name'=>'displayReservable'), $params);
foreach ($params as $key => $value) {
$_smarty_tpl->assign($key, $value);
}
?>

    <td class="reservable clickres slot" ref="<?php echo $_smarty_tpl->getValue('SlotRef');?>
" data-href="<?php echo $_smarty_tpl->getValue('Href');?>
"
        data-start="<?php echo rawurlencode((string)$_smarty_tpl->getValue('Slot')->BeginDate()->Format('Y-m-d H:i:s'));?>
"
        data-end="<?php echo rawurlencode((string)$_smarty_tpl->getValue('Slot')->EndDate()->Format('Y-m-d H:i:s'));?>
" data-min="<?php echo $_smarty_tpl->getValue('Slot')->BeginDate()->Timestamp();?>
"
        data-max="<?php echo $_smarty_tpl->getValue('Slot')->EndDate()->Timestamp();?>
" data-resourceId="<?php echo $_smarty_tpl->getValue('ResourceId');?>
">&nbsp;
    </td>
<?php
}}
/*/ smarty_template_function_displayReservable_663651327691b319508e742_87261751 */
/* smarty_template_function_displayRestricted_663651327691b319508e742_87261751 */
if (!function_exists('smarty_template_function_displayRestricted_663651327691b319508e742_87261751')) {
function smarty_template_function_displayRestricted_663651327691b319508e742_87261751(\Smarty\Template $_smarty_tpl,$params) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Schedule';
$params = array_merge(array('name'=>'displayRestricted'), $params);
foreach ($params as $key => $value) {
$_smarty_tpl->assign($key, $value);
}
?>

    <td ref="<?php echo $_smarty_tpl->getValue('SlotRef');?>
" class="restricted slot" data-href="<?php echo $_smarty_tpl->getValue('Href');?>
"
        data-start="<?php echo rawurlencode((string)$_smarty_tpl->getValue('Slot')->BeginDate()->Format('Y-m-d H:i:s'));?>
"
        data-end="<?php echo rawurlencode((string)$_smarty_tpl->getValue('Slot')->EndDate()->Format('Y-m-d H:i:s'));?>
" data-min="<?php echo $_smarty_tpl->getValue('Slot')->BeginDate()->Timestamp();?>
"
        data-max="<?php echo $_smarty_tpl->getValue('Slot')->EndDate()->Timestamp();?>
" data-resourceId="<?php echo $_smarty_tpl->getValue('ResourceId');?>
">&nbsp;
    </td>
<?php
}}
/*/ smarty_template_function_displayRestricted_663651327691b319508e742_87261751 */
/* smarty_template_function_displayUnreservable_663651327691b319508e742_87261751 */
if (!function_exists('smarty_template_function_displayUnreservable_663651327691b319508e742_87261751')) {
function smarty_template_function_displayUnreservable_663651327691b319508e742_87261751(\Smarty\Template $_smarty_tpl,$params) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Schedule';
$params = array_merge(array('name'=>'displayUnreservable'), $params);
foreach ($params as $key => $value) {
$_smarty_tpl->assign($key, $value);
}
?>

    <td ref="<?php echo $_smarty_tpl->getValue('SlotRef');?>
" class="unreservable slot" data-href="<?php echo $_smarty_tpl->getValue('Href');?>
"
        data-start="<?php echo rawurlencode((string)$_smarty_tpl->getValue('Slot')->BeginDate()->Format('Y-m-d H:i:s'));?>
"
        data-end="<?php echo rawurlencode((string)$_smarty_tpl->getValue('Slot')->EndDate()->Format('Y-m-d H:i:s'));?>
" data-min="<?php echo $_smarty_tpl->getValue('Slot')->BeginDate()->Timestamp();?>
"
        data-max="<?php echo $_smarty_tpl->getValue('Slot')->EndDate()->Timestamp();?>
" data-resourceId="<?php echo $_smarty_tpl->getValue('ResourceId');?>
">&nbsp;
    </td>
<?php
}}
/*/ smarty_template_function_displayUnreservable_663651327691b319508e742_87261751 */
/* smarty_template_function_displaySlot_663651327691b319508e742_87261751 */
if (!function_exists('smarty_template_function_displaySlot_663651327691b319508e742_87261751')) {
function smarty_template_function_displaySlot_663651327691b319508e742_87261751(\Smarty\Template $_smarty_tpl,$params) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Schedule';
$params = array_merge(array('name'=>'displaySlot'), $params);
foreach ($params as $key => $value) {
$_smarty_tpl->assign($key, $value);
}
?>

    <?php $_smarty_tpl->getSmarty()->getRuntime('TplFunction')->callTemplateFunction($_smarty_tpl, $_smarty_tpl->getValue('DisplaySlotFactory')->GetFunction($_smarty_tpl->getValue('Slot'),$_smarty_tpl->getValue('AccessAllowed')), array('Slot'=>$_smarty_tpl->getValue('Slot'),'Href'=>$_smarty_tpl->getValue('Href'),'SlotRef'=>$_smarty_tpl->getValue('SlotRef'),'ResourceId'=>$_smarty_tpl->getValue('ResourceId')), true);?>

<?php
}}
/*/ smarty_template_function_displaySlot_663651327691b319508e742_87261751 */
/* {block "header"} */
class Block_746715609691b31950c1e30_20939752 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Schedule';
?>

    <?php $_smarty_tpl->renderSubTemplate('file:globalheader.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('Qtip'=>true,'Select2'=>true,'DatePicker'=>true,'cssFiles'=>'scripts/css/jqtree.css,css/schedule.css','printCssFiles'=>'css/schedule.print.css'), (int) 0, $_smarty_current_dir);
}
}
/* {/block "header"} */
/* {block "actions"} */
class Block_1558842284691b31950ccf20_20768117 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Schedule';
?>

                            <div class="d-flex align-items-center">
                                <a href="#" id="print_schedule" class="link-primary me-1" title="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Print'), $_smarty_tpl);?>
"><span
                                        class="bi bi-printer"></span></a>
                                <a href="#" id="make_default" class="link-primary me-2" style="display:none;"><i
                                        class="bi bi-star-fill"></i></a>
                                <a href="#" class="schedule-style me-1" id="schedule_standard"
                                    schedule-display="<?php echo ScheduleStyle::Standard;?>
">
                                    <img src="img/table.png" alt="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'StandardScheduleDisplay'), $_smarty_tpl);?>
" />
                                </a>
                                <a href="#" class="schedule-style me-1" id="schedule_tall" schedule-display="<?php echo ScheduleStyle::Tall;?>
">
                                    <img src="img/table-tall.png" alt="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'TallScheduleDisplay'), $_smarty_tpl);?>
" />
                                </a>
                                <a href="#" class="schedule-style d-none d-md-block me-1" id="schedule_wide"
                                    schedule-display="<?php echo ScheduleStyle::Wide;?>
">
                                    <img src="img/table-wide.png" alt="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'WideScheduleDisplay'), $_smarty_tpl);?>
" />
                                </a>
                                <a href="#" class="schedule-style d-none d-md-block" id="schedule_week"
                                    schedule-display="<?php echo ScheduleStyle::CondensedWeek;?>
">
                                    <img src="img/table-week.png" alt="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'CondensedWeekScheduleDisplay'), $_smarty_tpl);?>
" />
                                </a>
                            </div>
                            <?php if ((true && ($_smarty_tpl->hasVariable('SubscriptionUrl') && null !== ($_smarty_tpl->getValue('SubscriptionUrl') ?? null))) && $_smarty_tpl->getValue('SubscriptionUrl') != null && $_smarty_tpl->getValue('ShowSubscription') && $_smarty_tpl->getValue('LoggedIn')) {?>
                                <div class="d-flex align-items-center"><i class="bi bi-rss-fill link-primary me-1"></i>
                                    <a class="link-primary me-1" target="_blank" href="<?php echo $_smarty_tpl->getValue('SubscriptionUrl')->GetAtomUrl();?>
">Atom</a>
                                    <div class="vr me-1"></div>
                                    <a class="link-primary" target="_blank" href="<?php echo $_smarty_tpl->getValue('SubscriptionUrl')->GetWebcalUrl();?>
">iCalendar</a>
                                </div>
                            <?php }?>
                        <?php
}
}
/* {/block "actions"} */
/* {block "schedule_control"} */
class Block_267050358691b31950cbe43_05266844 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Schedule';
?>

            <div class="row">
                <?php $_smarty_tpl->assign('titleWidth', "col-sm-12 col-12", false, NULL);?>
                <?php if (!(true && ($_smarty_tpl->hasVariable('HideSchedule') && null !== ($_smarty_tpl->getValue('HideSchedule') ?? null))) || !$_smarty_tpl->getValue('HideSchedule')) {?>
                    <?php $_smarty_tpl->assign('titleWidth', "col-sm-6 col-12", false, NULL);?>
                    <div id="schedule-actions" class="col-sm-3 col-12">
                        <?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_1558842284691b31950ccf20_20768117', "actions", $this->tplIndex);
?>

                    </div>
                <?php }?>

                <div id="schedule-title" class="schedule_title <?php echo $_smarty_tpl->getValue('titleWidth');?>
">
                    <div class="d-flex justify-content-center">
                        <?php if ($_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('Schedules')) > 1) {?>
                            <label for="schedules" class="visually-hidden"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Schedules'), $_smarty_tpl);?>
</label>
                            <select id="schedules" class="form-select w-auto">
                                <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Schedules'), 'schedule');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('schedule')->value) {
$foreach0DoElse = false;
?>
                                    <option value="<?php echo $_smarty_tpl->getValue('schedule')->GetId();?>
" <?php if ($_smarty_tpl->getValue('schedule')->GetId() == $_smarty_tpl->getValue('ScheduleId')) {?>selected="selected"
                                        <?php }?>>
                                        <?php echo $_smarty_tpl->getValue('schedule')->GetName();?>
</option>
                                <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                            </select>
                        <?php }?>
                        <a class="link-primary" href="#" id="calendar_toggle" title="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ShowHideNavigation'), $_smarty_tpl);?>
"
                            data-bs-toggle="collapse" data-bs-target="#individualDates" aria-expanded="false"
                            aria-controls="individualDates">
                            <span class="bi bi-calendar"></span>
                            <span class="visually-hidden"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ShowHideNavigation'), $_smarty_tpl);?>
</span>
                        </a>
                    </div>
                </div>
            </div>

            <div id="individualDates" class="collapse">
                <div class="d-flex justify-content-center align-items-center mt-2">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type='checkbox' id='multidateselect' />
                        <label class="form-check-label" for='multidateselect'><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'SpecificDates'), $_smarty_tpl);?>
</label>
                    </div>
                </div>
                <div class="text-center" id="individualDatesList"></div>
                <button class="btn btn-sm btn-primary mx-auto" href="#" id="individualDatesGo">
                    <i class="bi bi-search me-1"></i><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'SpecificDates'), $_smarty_tpl);?>

                </button>
                <div type="text" id="datepicker" class="collapse"></div>
            </div>



            <?php $_smarty_tpl->getSmarty()->getRuntime('Capture')->open($_smarty_tpl, "date_navigation", null, null);?>
                <?php if (!(true && ($_smarty_tpl->hasVariable('HideSchedule') && null !== ($_smarty_tpl->getValue('HideSchedule') ?? null))) || !$_smarty_tpl->getValue('HideSchedule')) {?>
                    <div class="schedule-dates d-flex justify-content-center mt-2 fs-5 gap-2">
                        <?php $_smarty_tpl->assign('TodaysDate', Date::Now(), false, NULL);?>
                        <a href="#" class="change-date link-primary" data-year="<?php echo $_smarty_tpl->getValue('TodaysDate')->Year();?>
"
                            data-month="<?php echo $_smarty_tpl->getValue('TodaysDate')->Month();?>
" data-day="<?php echo $_smarty_tpl->getValue('TodaysDate')->Day();?>
" alt="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Today'), $_smarty_tpl);?>
"><i
                                class="bi bi-house-fill"></i>
                            <span class="visually-hidden"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Today'), $_smarty_tpl);?>
</span>
                        </a>
                        <?php $_smarty_tpl->assign('FirstDate', $_smarty_tpl->getValue('DisplayDates')->GetBegin(), false, NULL);?>
                        <?php $_smarty_tpl->assign('LastDate', $_smarty_tpl->getValue('DisplayDates')->GetEnd()->AddDays(-1), false, NULL);?>
                        <a href="#" class="change-date link-primary" data-year="<?php echo $_smarty_tpl->getValue('PreviousDate')->Year();?>
"
                            data-month="<?php echo $_smarty_tpl->getValue('PreviousDate')->Month();?>
" data-day="<?php echo $_smarty_tpl->getValue('PreviousDate')->Day();?>
"><i
                                class="bi bi-arrow-left-circle-fill"></i></a>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('FirstDate')), $_smarty_tpl);?>

                        <?php if ($_smarty_tpl->getValue('ShowWeekNumbers')) {?>(<?php echo $_smarty_tpl->getValue('FirstDate')->WeekNumber();?>
)<?php }?>
                        -
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('LastDate')), $_smarty_tpl);?>

                        <?php if ($_smarty_tpl->getValue('ShowWeekNumbers')) {?>(<?php echo $_smarty_tpl->getValue('LastDate')->WeekNumber();?>
)<?php }?>
                        <a href="#" class="change-date link-primary" data-year="<?php echo $_smarty_tpl->getValue('NextDate')->Year();?>
" data-month="<?php echo $_smarty_tpl->getValue('NextDate')->Month();?>
"
                            data-day="<?php echo $_smarty_tpl->getValue('NextDate')->Day();?>
"><i class="bi bi-arrow-right-circle-fill"></i></a>
                    </div>
                    <?php if ($_smarty_tpl->getValue('ShowFullWeekLink')) {?>
                        <div class="d-flex justify-content-center fs-5">
                            <a class="link-primary" href="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('add_querystring')->handle(array('key'=>'SHOW_FULL_WEEK','value'=>1), $_smarty_tpl);?>
"
                                id="showFullWeek">(<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ShowFullWeek'), $_smarty_tpl);?>
)</a>
                        </div>
                    <?php }?>
                <?php }?>
            <?php $_smarty_tpl->getSmarty()->getRuntime('Capture')->close($_smarty_tpl);?>

            <?php echo $_smarty_tpl->getSmarty()->getRuntime('Capture')->getBuffer($_smarty_tpl, 'date_navigation');?>

        <?php
}
}
/* {/block "schedule_control"} */
/* {block "legend"} */
class Block_1180233667691b31950e9a38_17522217 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Schedule';
?>

                <div class="schedule-legend mt-3">
                    <div class="d-none d-sm-flex justify-content-center flex-wrap gap-1 text-center">
                        <div
                            class="legend reservable border border-dark-subtle rounded-2 d-flex align-items-center justify-content-center lh-sm py-1">
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Reservable'), $_smarty_tpl);?>
</div>
                        <div
                            class="legend unreservable border border-dark-subtle rounded-2 d-flex align-items-center justify-content-center lh-sm py-1">
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Unreservable'), $_smarty_tpl);?>
</div>
                        <div
                            class="legend reserved border border-dark-subtle rounded-2 d-flex align-items-center justify-content-center lh-sm py-1">
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Reserved'), $_smarty_tpl);?>
</div>
                        <?php if ($_smarty_tpl->getValue('LoggedIn')) {?>
                            <div
                                class="legend reserved mine border border-dark-subtle rounded-2 d-flex align-items-center justify-content-center lh-sm py-1">
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'MyReservation'), $_smarty_tpl);?>

                            </div>
                            <div
                                class="legend reserved participating border border-dark-subtle rounded-2 d-flex align-items-center justify-content-center lh-sm py-1">
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Participant'), $_smarty_tpl);?>
</div>
                        <?php }?>
                        <div
                            class="legend reserved pending border border-dark-subtle rounded-2 d-flex align-items-center justify-content-center lh-sm py-1">
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Pending'), $_smarty_tpl);?>
</div>
                        <div
                            class="legend pasttime border border-dark-subtle rounded-2 d-flex align-items-center justify-content-center lh-sm py-1">
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Past'), $_smarty_tpl);?>
</div>
                        <div
                            class="legend restricted border border-dark-subtle rounded-2 d-flex align-items-center justify-content-center lh-sm py-1">
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Restricted'), $_smarty_tpl);?>
</div>
                    </div>
                </div>
            <?php
}
}
/* {/block "legend"} */
/* {block "reservations"} */
class Block_1343054818691b31950f5ca3_41624907 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Schedule';
?>

                        <?php $_smarty_tpl->renderSubTemplate("file:Schedule/schedule-reservations-grid.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>
                    <?php
}
}
/* {/block "reservations"} */
/* {block "scripts-before"} */
class Block_718285615691b31950ffc32_71425789 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Schedule';
?>


<?php
}
}
/* {/block "scripts-before"} */
/* {block "scripts-after"} */
class Block_431214766691b319510a0f3_29833002 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Schedule';
?>


<?php
}
}
/* {/block "scripts-after"} */
}

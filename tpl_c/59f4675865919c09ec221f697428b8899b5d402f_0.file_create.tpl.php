<?php
/* Smarty version 5.6.0, created on 2025-11-17 16:00:01
  from 'file:Reservation/create.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b3871821021_30568946',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '59f4675865919c09ec221f697428b8899b5d402f' => 
    array (
      0 => 'Reservation/create.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:globalheader.tpl' => 1,
    'file:Reservation/participation.tpl' => 1,
    'file:Reservation/private-participation.tpl' => 2,
    'file:Reservation/invitees.tpl' => 1,
    'file:javascript-includes.tpl' => 1,
    'file:Reservation/pdf_libraries.tpl' => 1,
    'file:Reservation/pdf.tpl' => 1,
    'file:globalfooter.tpl' => 1,
  ),
))) {
function content_691b3871821021_30568946 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Reservation';
$_smarty_tpl->getSmarty()->getRuntime('TplFunction')->registerTplFunctions($_smarty_tpl, array (
  'displayResource' => 
  array (
    'compiled_filepath' => 'C:\\xampp\\htdocs\\app\\tpl_c\\59f4675865919c09ec221f697428b8899b5d402f_0.file_create.tpl.php',
    'uid' => '59f4675865919c09ec221f697428b8899b5d402f',
    'call_name' => 'smarty_template_function_displayResource_2044553569691b38717a69e7_43779901',
  ),
));
$_smarty_tpl->getInheritance()->init($_smarty_tpl, false);
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_1644930228691b38717c5e07_27310587', "header");
?>




<div id="page-reservation">
    <div id="reservation-box" class="mx-3">
        <form id="form-reservation" method="post" enctype="multipart/form-data" role="form">

            <div class="d-flex align-items-center justify-content-between border-bottom my-3 py-2">
                <div class="reservationHeader">
                    <h3 class="mb-0"><?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_529473018691b38717d6cb7_53772298', 'reservationHeader');
?>

                    </h3>
                </div>
                <div class="float-end buttonsEdit">
                    <button type="button" class="btn btn-sm btn-outline-secondary"
                        onclick="window.location='<?php echo $_smarty_tpl->getValue('ReturnUrl');?>
'">
                        <i class="bi bi-arrow-left-circle-fill"></i>
                        <span><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Cancel'), $_smarty_tpl);?>
</span>
                    </button>
                    <?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_1581248999691b38717da342_86666216', "submitButtons");
?>

                </div>
            </div>

            <div class="row gx-2">
                <div class="reservationTitle col-12 border-bottom py-2">
                    <div class="form-group">
                        <label class="fw-bold mb-0" for="reservationTitle"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ReservationTitle"), $_smarty_tpl);?>

                            <?php if ($_smarty_tpl->getValue('TitleRequired')) {?>
                            <i class="bi bi-asterisk text-danger align-top text-small"></i>
                            <?php }?>
                        </label>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('textbox')->handle(array('name'=>"RESERVATION_TITLE",'class'=>"form-control has-feedback",'value'=>"ReservationTitle",'id'=>"reservationTitle",'maxlength'=>"300",'required'=>$_smarty_tpl->getValue('TitleRequired')), $_smarty_tpl);?>

                    </div>
                </div>
                <?php $_smarty_tpl->assign('detailsCol', "col-12", false, NULL);?>

                <?php if ($_smarty_tpl->getValue('ShowParticipation') && $_smarty_tpl->getValue('AllowParticipation') && $_smarty_tpl->getValue('ShowReservationDetails')) {?>
                <?php $_smarty_tpl->assign('detailsCol', "col-12 col-sm-6", false, NULL);?>
                <?php }?>

                <div class="form-group <?php echo $_smarty_tpl->getValue('detailsCol');?>
 py-2 border-bottom">
                    <label class="fw-bold" for="userName"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Owner'), $_smarty_tpl);?>
</label>
                    <?php if ($_smarty_tpl->getValue('ShowUserDetails') && $_smarty_tpl->getValue('ShowReservationDetails')) {?>
                    <a href="#" id="userName" data-userid="<?php echo $_smarty_tpl->getValue('UserId');?>
" class="link-primary"><?php echo $_smarty_tpl->getValue('ReservationUserName');?>
</a>
                    <?php } else { ?>
                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Private'), $_smarty_tpl);?>

                    <?php }?>
                    <input id="userId" type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'USER_ID'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('UserId');?>
" />
                    <?php if ($_smarty_tpl->getValue('CanChangeUser')) {?>
                    <a href="#" id="showChangeUsers" class="link-primary"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Change'), $_smarty_tpl);?>
 <i
                            class="bi bi-person-fill"></i></a>
                    <div class="modal fade" id="changeUserDialog" tabindex="-1" role="dialog"
                        aria-labelledby="usersModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-scrollable">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="usersModalLabel"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ChangeUser'), $_smarty_tpl);?>

                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-hidden="true"></button>
                                </div>
                                <div class="modal-body">
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary"
                                        data-bs-dismiss="modal"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Cancel'), $_smarty_tpl);?>
</button>
                                    <button type="button" class="btn btn-primary"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Done'), $_smarty_tpl);?>
</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php }?>
                    <div id="availableCredits" <?php if (!$_smarty_tpl->getValue('CreditsEnabled')) {?>class="d-none" <?php }?>>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AvailableCredits'), $_smarty_tpl);?>

                        <span id="availableCreditsCount" class="fw-bold"><?php echo $_smarty_tpl->getValue('CurrentUserCredits');?>
</span> |
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'CreditsRequired'), $_smarty_tpl);?>

                        <span id="requiredCreditsCount">
                            <span class="spinner-border spinner-border-sm" role="status"></span></span>
                        <span id="creditCost" class="fw-bold"></span>
                    </div>


                    <div class="mb-4" id="changeUsers" style="display: none;">
                        <div class="form-group d-flex align-items-center gap-1">
                            <label for="changeUserAutocomplete" class="visually-hidden"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'User'), $_smarty_tpl);?>
</label>
                            <input type="text" id="changeUserAutocomplete"
                                class="form-control form-control-sm user-search" />
                            <span class="vr m-2"></span>
                            <a href="#" id="promptForChangeUsers" class="link-primary">
                                <i class="bi bi-people-fill"></i>
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AllUsers'), $_smarty_tpl);?>

                            </a>
                        </div>
                    </div>
                </div>

                <div class="form-group <?php echo $_smarty_tpl->getValue('detailsCol');?>
 py-2 border-bottom">
                    <?php if ($_smarty_tpl->getValue('ShowParticipation') && $_smarty_tpl->getValue('AllowParticipation') && $_smarty_tpl->getValue('ShowReservationDetails')) {?>
                    <?php $_smarty_tpl->renderSubTemplate("file:Reservation/participation.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>
                    <?php } else { ?>
                    <?php $_smarty_tpl->renderSubTemplate("file:Reservation/private-participation.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>
                    <?php }?>
                </div>


                <div class="reservationDates col-12 py-2 border-bottom">
                    <div class="d-flex flex-wrap">
                        <div class="form-group d-flex align-items-center me-2">
                            <label for="BeginDate" class="reservationDate fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'BeginDate'), $_smarty_tpl);?>
</label>
                            <input type="date" id="BeginDate"
                                class="form-control form-control-sm d-inline-block dateinput<?php if ($_smarty_tpl->getValue('LockPeriods')) {?> no-show<?php }?>"
                                value="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('StartDate'),'key'=>'system'), $_smarty_tpl);?>
" />
                            <input type="hidden" id="formattedBeginDate" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'BEGIN_DATE'), $_smarty_tpl);?>

                                value="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('StartDate'),'key'=>'system'), $_smarty_tpl);?>
" />
                            <select id="BeginPeriod" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'BEGIN_PERIOD'), $_smarty_tpl);?>

                                class="form-select form-select-sm w-auto timeinput<?php if ($_smarty_tpl->getValue('LockPeriods')) {?> no-show<?php }?>"
                                title="Begin time">
                                <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('StartPeriods'), 'period');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('period')->value) {
$foreach0DoElse = false;
?>
                                <?php if ($_smarty_tpl->getValue('period')->IsReservable()) {?>
                                <?php $_smarty_tpl->assign('selected', '', false, NULL);?>
                                <?php if ($_smarty_tpl->getValue('period') == $_smarty_tpl->getValue('SelectedStart')) {?>
                                <?php $_smarty_tpl->assign('selected', ' selected="selected"', false, NULL);?>
                                <?php $_smarty_tpl->assign('startPeriod', $_smarty_tpl->getValue('period'), false, NULL);?>
                                <?php }?>
                                <option value="<?php echo $_smarty_tpl->getValue('period')->Begin();?>
" <?php echo $_smarty_tpl->getValue('selected');?>
><?php echo $_smarty_tpl->getValue('period')->Label();?>
</option>
                                <?php }?>
                                <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                            </select>
                            <?php if ($_smarty_tpl->getValue('LockPeriods')) {
echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('StartDate')), $_smarty_tpl);?>
 <?php echo $_smarty_tpl->getValue('startPeriod')->Label();
}?>
                        </div>

                        <div class="form-group d-flex align-items-center">
                            <label for="EndDate"
                                class="reservationDate fw-bold text-md-end pe-md-1"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'EndDate'), $_smarty_tpl);?>
</label>
                            <input type="date" id="EndDate"
                                class="form-control form-control-sm d-inline-block dateinput<?php if ($_smarty_tpl->getValue('LockPeriods')) {?> no-show<?php }?>"
                                value="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('EndDate'),'key'=>'system'), $_smarty_tpl);?>
" />
                            <input type="hidden" id="formattedEndDate" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'END_DATE'), $_smarty_tpl);?>

                                value="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('EndDate'),'key'=>'system'), $_smarty_tpl);?>
" />
                            <select id="EndPeriod" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'END_PERIOD'), $_smarty_tpl);?>

                                class="form-select form-select-sm w-auto timeinput<?php if ($_smarty_tpl->getValue('LockPeriods')) {?> no-show<?php }?>"
                                title="End time">
                                <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('EndPeriods'), 'period', false, NULL, 'endPeriods', array (
));
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('period')->value) {
$foreach1DoElse = false;
?>
                                <?php if ($_smarty_tpl->getValue('period')->IsReservable()) {?>
                                <?php $_smarty_tpl->assign('selected', '', false, NULL);?>
                                <?php if ($_smarty_tpl->getValue('period') == $_smarty_tpl->getValue('SelectedEnd')) {?>
                                <?php $_smarty_tpl->assign('selected', ' selected="selected"', false, NULL);?>
                                <?php $_smarty_tpl->assign('endPeriod', $_smarty_tpl->getValue('period'), false, NULL);?>
                                <?php }?>
                                <option value="<?php echo $_smarty_tpl->getValue('period')->End();?>
" <?php echo $_smarty_tpl->getValue('selected');?>
><?php echo $_smarty_tpl->getValue('period')->LabelEnd();?>
</option>
                                <?php }?>
                                <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                            </select>
                            <?php if ($_smarty_tpl->getValue('LockPeriods')) {
echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('EndDate')), $_smarty_tpl);?>
 <?php echo $_smarty_tpl->getValue('endPeriod')->LabelEnd();
}?>
                        </div>


                        <div class="reservationLength d-flex align-items-center ms-5">
                            <div class="form-group">
                                <span class="durationText fw-bold">
                                    <span id="durationDays">0</span> <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'days'), $_smarty_tpl);?>

                                    <span id="durationHours">0</span> <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'hours'), $_smarty_tpl);?>

                                    <span id="durationMinutes">0</span> <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'minutes'), $_smarty_tpl);?>

                                </span>
                            </div>
                        </div>

                        <?php if ($_smarty_tpl->getValue('ShowParticipation') && $_smarty_tpl->getValue('AllowParticipation') && $_smarty_tpl->getValue('ShowReservationDetails')) {?>
                        <div class=" d-flex align-items-center ms-5">
                            <a href="#" id="btnViewAvailability" class="link-primary"><i class="bi bi-calendar3"></i>
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ViewAvailability"), $_smarty_tpl);?>
</a>
                        </div>
                        <?php }?>
                    </div>

                    <?php if (!$_smarty_tpl->getValue('HideRecurrence')) {?>
                    <div class="pt-2"><?php echo $_smarty_tpl->getValue('HideRecurrence');?>

                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"RecurrenceControl",'RepeatTerminationDate'=>$_smarty_tpl->getValue('RepeatTerminationDate')), $_smarty_tpl);?>

                    </div>
                    <?php }?>

                </div>

                <div class="reservationResources col-12 col-sm-6 py-2 border-bottom" id="reservation-resources">
                    <div class="d-flex align-items-center gap-2">
                        <label class="fw-bold mb-0"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Resources"), $_smarty_tpl);?>
</label>
                        <?php if ($_smarty_tpl->getValue('ShowAdditionalResources')) {?>
                        <a id="btnAddResources" href="#" class="link-primary" data-bs-toggle="modal"
                            data-bs-target="#dialogResourceGroups"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Change'), $_smarty_tpl);?>
 <span
                                class="bi bi-plus-square-fill"></span></a>
                        <?php }?>
                    </div>

                    <div class="d-inline-block">
                        <div id="primaryResourceContainer">
                            <input type="hidden" id="scheduleId" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'SCHEDULE_ID'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('ScheduleId');?>
" />
                            <input class="resourceId" type="hidden" id="primaryResourceId" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'RESOURCE_ID'), $_smarty_tpl);?>

                                value="<?php echo $_smarty_tpl->getValue('ResourceId');?>
" />
                            <?php $_smarty_tpl->getSmarty()->getRuntime('TplFunction')->callTemplateFunction($_smarty_tpl, 'displayResource', array('resource'=>$_smarty_tpl->getValue('Resource')), true);?>

                        </div>

                        <div id="additionalResources">
                            <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('AvailableResources'), 'resource');
$foreach2DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('resource')->value) {
$foreach2DoElse = false;
?>
                            <?php if (is_array($_smarty_tpl->getValue('AdditionalResourceIds')) && $_smarty_tpl->getSmarty()->getModifierCallback('in_array')($_smarty_tpl->getValue('resource')->Id,$_smarty_tpl->getValue('AdditionalResourceIds'))) {?>
                            <input class="resourceId" type="hidden" name="<?php echo FormKeys::ADDITIONAL_RESOURCES;?>
[]"
                                value="<?php echo $_smarty_tpl->getValue('resource')->Id;?>
" />
                            <?php $_smarty_tpl->getSmarty()->getRuntime('TplFunction')->callTemplateFunction($_smarty_tpl, 'displayResource', array('resource'=>$_smarty_tpl->getValue('resource')), true);?>

                            <?php }?>
                            <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                        </div>
                    </div>
                </div>

                <div class="form-group col-12 col-sm-6 py-2 border-bottom">
                    <div class="accessoriesDiv">
                        <?php if ($_smarty_tpl->getValue('ShowReservationDetails') && $_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('AvailableAccessories') ?? null)===null||$tmp==='' ? array() ?? null : $tmp)) > 0) {?>
                        <div class="d-flex align-items-center gap-2">
                            <label class="fw-bold mb-0" for="addAccessoriesPrompt"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Accessories"), $_smarty_tpl);?>
</label>
                            <a href="#" id="addAccessoriesPrompt" class="link-primary" data-bs-toggle="modal"
                                data-bs-target="#dialogAddAccessories"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Add'), $_smarty_tpl);?>
 <span
                                    class="bi bi-plus-square-fill"></span></a>
                        </div>
                        <div id="accessories"></div>
                        <?php }?>
                    </div>
                </div>

                <div class="form-group col-12 py-2 border-bottom">
                    <?php if ($_smarty_tpl->getValue('ShowParticipation') && $_smarty_tpl->getValue('AllowParticipation') && $_smarty_tpl->getValue('ShowReservationDetails')) {?>
                    <?php $_smarty_tpl->renderSubTemplate("file:Reservation/invitees.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>
                    <?php } else { ?>
                    <?php $_smarty_tpl->renderSubTemplate("file:Reservation/private-participation.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>
                    <?php }?>
                </div>


                <?php if ($_smarty_tpl->getValue('RemindersEnabled')) {?>
                <div class="reservationReminders border-bottom py-2">
                    <label class="fw-bold mb-0"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'SendReminder'), $_smarty_tpl);?>
</label>
                    <div class="d-flex gap-5">
                        <div id="reminderOptionsStart" class="d-flex align-items-center flex-wrap gap-1">
                            <div class="form-check">
                                <input type="checkbox" id="startReminderEnabled"
                                    class="reminderEnabled form-check-input" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'START_REMINDER_ENABLED'), $_smarty_tpl);?>

                                    aria-label="Enable Start Reminder Interval" />
                            </div>
                            <label for="startReminderTime" class="visually-hidden">Start Reminder Time</label>
                            <label for="startReminderInterval" class="visually-hidden">Start Reminder Interval</label>
                            <input type="number" min="0" max="999" size="3" maxlength="3" value="15"
                                class="reminderTime form-control form-control-sm w-auto"
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'START_REMINDER_TIME'), $_smarty_tpl);?>
 id="startReminderTime" />
                            <select class="reminderInterval form-select form-select-sm w-auto"
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'START_REMINDER_INTERVAL'), $_smarty_tpl);?>
 id="startReminderInterval">
                                <option value="<?php echo ReservationReminderInterval::Minutes;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'minutes'), $_smarty_tpl);?>

                                </option>
                                <option value="<?php echo ReservationReminderInterval::Hours;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'hours'), $_smarty_tpl);?>
</option>
                                <option value="<?php echo ReservationReminderInterval::Days;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'days'), $_smarty_tpl);?>
</option>
                            </select>

                            <span class="reminderLabel"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ReminderBeforeStart'), $_smarty_tpl);?>
</span>
                        </div>
                        <div id="reminderOptionsEnd" class="d-flex align-items-center flex-wrap gap-1">
                            <div class="form-check">
                                <input type="checkbox" id="endReminderEnabled" class="reminderEnabled form-check-input"
                                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'END_REMINDER_ENABLED'), $_smarty_tpl);?>
 aria-label="Enable End Reminder Interval" />
                            </div>
                            <label for="endReminderTime" class="visually-hidden">End Reminder Time</label>
                            <label for="endReminderInterval" class="visually-hidden">End Reminder Interval</label>
                            <input type="number" min="0" max="999" size="3" maxlength="3" value="15"
                                class="reminderTime form-control form-control-sm w-auto"
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'END_REMINDER_TIME'), $_smarty_tpl);?>
 id="endReminderTime" />
                            <select class="reminderInterval form-select form-select-sm w-auto"
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'END_REMINDER_INTERVAL'), $_smarty_tpl);?>
 id="endReminderInterval">
                                <option value="<?php echo ReservationReminderInterval::Minutes;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'minutes'), $_smarty_tpl);?>

                                </option>
                                <option value="<?php echo ReservationReminderInterval::Hours;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'hours'), $_smarty_tpl);?>
</option>
                                <option value="<?php echo ReservationReminderInterval::Days;?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'days'), $_smarty_tpl);?>
</option>
                            </select>
                            <span class="reminderLabel"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ReminderBeforeEnd'), $_smarty_tpl);?>
</span>

                        </div>
                    </div>
                </div>
                <?php }?>

                <div class="reservationDescription border-bottom py-2">
                    <div class="form-group">
                        <label class="fw-bold mb-0" for="description">
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ReservationDescription"), $_smarty_tpl);
if ($_smarty_tpl->getValue('DescriptionRequired')) {?><i
                                class="bi bi-asterisk text-danger align-top text-small"></i>
                            <?php }?>
                        </label>
                        <textarea id="description" name="<?php echo FormKeys::DESCRIPTION;?>
" class="form-control has-feedback"
                            <?php if ($_smarty_tpl->getValue('DescriptionRequired')) {?>required="required" <?php }?>><?php echo $_smarty_tpl->getValue('Description');?>
</textarea>
                    </div>

                    <?php if (!( !$_smarty_tpl->hasVariable('ReferenceNumber') || empty($_smarty_tpl->getValue('ReferenceNumber')))) {?>
                    <div class="">
                        <div class="form-group">
                            <label class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ReferenceNumber'), $_smarty_tpl);?>
</label>
                            <?php echo $_smarty_tpl->getValue('ReferenceNumber');?>

                        </div>
                    </div>
                    <?php }?>
                </div>
            </div>

            <div class="order-bottom border-bottom py-2">
                <div id="custom-attributes-placeholder"></div>
            </div>
            <?php if ($_smarty_tpl->getValue('UploadsEnabled')) {?>
            <div class="border-bottom py-2">
                <div class="reservationAttachments">

                    <label class="fw-bold mb-0"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AttachFile'), $_smarty_tpl);?>
 <span
                            class="note fst-italic">(<?php echo $_smarty_tpl->getValue('MaxUploadSize');?>
 MB <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Maximum'), $_smarty_tpl);?>
)</span>
                    </label>

                    <div id="reservationAttachments">
                        <div class="attachment-item">
                            <label class="fw-bold" for="reservationUploadFile">Reservation Upload File</label>
                            <input type="file" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'RESERVATION_FILE','multi'=>true), $_smarty_tpl);?>
 id="reservationUploadFile"
                                class="form-control form-control-sm w-auto" />
                            <a class="add-attachment link-primary" href="#"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Add'), $_smarty_tpl);?>
<i
                                    class="bi bi-plus-square-fill ms-1"></i></a>
                            <a class="remove-attachment link-primary" href="#"><span
                                    class="visually-hidden"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Delete'), $_smarty_tpl);?>
</span><i
                                    class="bi bi-dash-square-fill"></i></a>
                        </div>
                    </div>
                </div>
            </div>
            <?php }?>

            <?php if ($_smarty_tpl->getValue('Terms') != null) {?>
            <div class="py-2" id="termsAndConditions">
                <div class="">
                    <?php if ($_smarty_tpl->getValue('TermsAccepted')) {?>
                    <div class="">
                        <i class="bi bi-check-square-fill me-1"></i><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'IAccept'), $_smarty_tpl);?>

                        <a href="<?php echo $_smarty_tpl->getValue('Terms')->DisplayUrl();?>
" class="link-primary"
                            target="_blank"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'TheTermsOfService'), $_smarty_tpl);?>
</a>
                    </div>
                    <?php } else { ?>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="termsAndConditionsAcknowledgement"
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'TOS_ACKNOWLEDGEMENT'), $_smarty_tpl);?>
 <?php if ($_smarty_tpl->getValue('TermsAccepted')) {?>checked="checked" <?php }?> />
                        <label for="termsAndConditionsAcknowledgement"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'IAccept'), $_smarty_tpl);?>
</label>
                        <a href="<?php echo $_smarty_tpl->getValue('Terms')->DisplayUrl();?>
" class="link-primary"
                            target="_blank"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'TheTermsOfService'), $_smarty_tpl);?>
</a>
                    </div>
                    <?php }?>
                </div>
            </div>
            <?php }?>


            <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'RESERVATION_ID'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('ReservationId');?>
" />
            <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'REFERENCE_NUMBER'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('ReferenceNumber');?>
" id="referenceNumber" />
            <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'RESERVATION_ACTION'), $_smarty_tpl);?>
 value="<?php echo $_smarty_tpl->getValue('ReservationAction');?>
" />
            <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'DELETE_REASON'), $_smarty_tpl);?>
 value="" id="hdnDeleteReason" />

            <input type="hidden" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'SERIES_UPDATE_SCOPE'), $_smarty_tpl);?>
 id="hdnSeriesUpdateScope"
                value="<?php echo SeriesUpdateScope::FullSeries;?>
" />

            <div class="">
                <div class="reservationButtons clearfix">
                    <div class="float-sm-end">
                        <button type="button" class="btn btn-sm btn-outline-secondary"
                            onclick="window.location='<?php echo $_smarty_tpl->getValue('ReturnUrl');?>
'">
                            <i class="bi bi-arrow-left-circle-fill"></i>
                            <span class="d-none d-sm-inline-block"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Cancel'), $_smarty_tpl);?>
</span>
                        </button>
                        <?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_1073319162691b3871802603_00016063', "submitButtons");
?>

                    </div>
                </div>
            </div>

            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('csrf_token')->handle(array(), $_smarty_tpl);?>


            <?php if ($_smarty_tpl->getValue('UploadsEnabled')) {?>
            <?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_352962102691b38718035b9_44200936', 'attachments');
?>

            <?php }?>

            <div id="retrySubmitParams" class="d-none"></div>
        </form>
    </div>
</div>

<div class="modal fade" id="dialogResourceGroups" tabindex="-1" role="dialog" aria-labelledby="resourcesModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="resourcesModalLabel"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AddResources'), $_smarty_tpl);?>
</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <div id="resourceGroups"></div>
            </div>
            <div class="modal-footer">
                <div id="checking-availability" class="float-start"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'CheckingAvailability'), $_smarty_tpl);?>
 <div
                        class="spinner-border spinner-border-sm" role="status"></div>
                </div>
                <div id="checking-availability-error" class="float-start no-show">
                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'CheckingAvailabilityError'), $_smarty_tpl);?>
</div>
                <button type="button" class="btn btn-outline-secondary btnClearAddResources"
                    data-bs-dismiss="modal"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Cancel'), $_smarty_tpl);?>
</button>
                <button type="button" class="btn btn-primary btnConfirmAddResources"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Done'), $_smarty_tpl);?>
</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="dialogAddAccessories" tabindex="-1" role="dialog" aria-labelledby="accessoryModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="accessoryModalLabel"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AddAccessories'), $_smarty_tpl);?>
</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
            </div>
            <div class="modal-body">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Accessory'), $_smarty_tpl);?>
</th>
                            <th><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'QuantityRequested'), $_smarty_tpl);?>
</th>
                            <th><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'QuantityAvailable'), $_smarty_tpl);?>
</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('AvailableAccessories'), 'accessory');
$foreach3DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('accessory')->value) {
$foreach3DoElse = false;
?>
                        <tr accessory-id="<?php echo $_smarty_tpl->getValue('accessory')->GetId();?>
">
                            <td><?php echo $_smarty_tpl->getValue('accessory')->GetName();?>
</td>
                            <td>
                                <input type="hidden" class="name" value="<?php echo $_smarty_tpl->getValue('accessory')->GetName();?>
" />
                                <input type="hidden" class="id" value="<?php echo $_smarty_tpl->getValue('accessory')->GetId();?>
" />
                                <input type="hidden" class="resource-ids"
                                    value="<?php echo $_smarty_tpl->getSmarty()->getModifierCallback('join')($_smarty_tpl->getValue('accessory')->ResourceIds(),',');?>
" />
                                <label for="accessory<?php echo $_smarty_tpl->getValue('accessory')->GetId();?>
"
                                    class="visually-hidden"><?php echo $_smarty_tpl->getValue('accessory')->GetName();?>
</label>
                                <?php if ($_smarty_tpl->getValue('accessory')->GetQuantityAvailable() == 1) {?>
                                <input class="form-check-input" type="checkbox" name="accessory<?php echo $_smarty_tpl->getValue('accessory')->GetId();?>
"
                                    id="accessory<?php echo $_smarty_tpl->getValue('accessory')->GetId();?>
" value="1" size="3" aria-label="checkbox" />
                                <?php } else { ?>
                                <input type="number" min="0" max="999"
                                    class="form-control form-control-sm accessory-quantity"
                                    name="accessory<?php echo $_smarty_tpl->getValue('accessory')->GetId();?>
" id="accessory<?php echo $_smarty_tpl->getValue('accessory')->GetId();?>
" value="0"
                                    size="3" />
                                <?php }?>
                            </td>
                            <td accessory-quantity-id="<?php echo $_smarty_tpl->getValue('accessory')->GetId();?>
"
                                accessory-quantity-available="<?php echo $_smarty_tpl->getValue('accessory')->GetQuantityAvailable();?>
">
                                <?php echo (($tmp = $_smarty_tpl->getValue('accessory')->GetQuantityAvailable() ?? null)===null||$tmp==='' ? '&infin;' ?? null : $tmp);?>
</td>
                        </tr>
                        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                    </tbody>
                </table>

            </div>
            <div class="modal-footer">
                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('cancel_button')->handle(array(), $_smarty_tpl);?>

                <button id="btnConfirmAddAccessories" type="button"
                    class="btn btn-primary"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Done'), $_smarty_tpl);?>
</button>
            </div>
        </div>
    </div>
</div>


<div id="wait-box" class="modal fade" aria-labelledby="update-boxLabel" data-bs-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-body">
                <div id="creatingNotification" class="text-center">
                    <h3 id="createUpdateMessage" class="d-none">
                        <?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_1081604276691b387180a413_82034795', "ajaxMessage");
?>

                    </h3>
                    <h3 id="checkingInMessage" class="d-none">
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'CheckingIn'), $_smarty_tpl);?>

                    </h3>
                    <h3 id="checkingOutMessage" class="d-none">
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'CheckingOut'), $_smarty_tpl);?>

                    </h3>
                    <h3 id="joiningWaitingList" class="d-none">
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AddingToWaitlist'), $_smarty_tpl);?>

                    </h3>
                    <div class="spinner-border text-secondary" style="width: 3rem; height: 3rem;" role="status"></div>
                </div>
                <div id="result" class="text-center"></div>
            </div>
        </div>
    </div>
</div>

<div id="user-availability-box"></div>

</div>

<?php 
$_smarty_tpl->getInheritance()->instanceBlock($_smarty_tpl, 'Block_2129279625691b387180b574_39413869', 'extras');
?>


<?php $_smarty_tpl->renderSubTemplate("file:javascript-includes.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('Qtip'=>false), (int) 0, $_smarty_current_dir);
?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"DatePickerSetupControl",'ControlId'=>"BeginDate",'AltId'=>"formattedBeginDate",'DefaultDate'=>$_smarty_tpl->getValue('StartDate'),'MinDate'=>$_smarty_tpl->getValue('AvailabilityStart'),'MaxDate'=>$_smarty_tpl->getValue('AvailabilityEnd'),'FirstDay'=>$_smarty_tpl->getValue('FirstWeekday')), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"DatePickerSetupControl",'ControlId'=>"EndDate",'AltId'=>"formattedEndDate",'DefaultDate'=>$_smarty_tpl->getValue('EndDate'),'MinDate'=>$_smarty_tpl->getValue('AvailabilityStart'),'MaxDate'=>$_smarty_tpl->getValue('AvailabilityEnd'),'FirstDay'=>$_smarty_tpl->getValue('FirstWeekday')), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"DatePickerSetupControl",'ControlId'=>"EndRepeat",'AltId'=>"formattedEndRepeat",'DefaultDate'=>$_smarty_tpl->getValue('RepeatTerminationDate'),'MinDate'=>$_smarty_tpl->getValue('StartDate'),'MaxDate'=>$_smarty_tpl->getValue('AvailabilityEnd'),'FirstDay'=>$_smarty_tpl->getValue('FirstWeekday')), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('control')->handle(array('type'=>"DatePickerSetupControl",'ControlId'=>"RepeatDate",'AltId'=>"formattedRepeatDate",'MaxDate'=>$_smarty_tpl->getValue('AvailabilityEnd'),'FirstDay'=>$_smarty_tpl->getValue('FirstWeekday'),'MinDate'=>Date::Now()->ToTimezone($_smarty_tpl->getValue('Timezone'))), $_smarty_tpl);?>


<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/moment.min.js"), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"resourcePopup.js"), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"userPopup.js"), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"date-helper.js"), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"recurrence.js"), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"reservation.js"), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"autocomplete.js"), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"force-numeric.js"), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"reservation-reminder.js"), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"ajax-helpers.js"), $_smarty_tpl);?>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"js/tree.jquery.js"), $_smarty_tpl);?>


<?php $_smarty_tpl->renderSubTemplate("file:Reservation/pdf_libraries.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
echo '<script'; ?>
 type="text/javascript">
    $(function() {
        var scopeOptions = {
            instance: '<?php echo SeriesUpdateScope::ThisInstance;?>
',
            full: '<?php echo SeriesUpdateScope::FullSeries;?>
',
            future: '<?php echo SeriesUpdateScope::FutureInstances;?>
'
        };

        var reservationOpts = {
            additionalResourceElementId: '<?php echo FormKeys::ADDITIONAL_RESOURCES;?>
',
            accessoryListInputId: '<?php echo FormKeys::ACCESSORY_LIST;?>
[]',
            returnUrl: '<?php echo $_smarty_tpl->getValue('ReturnUrl');?>
',
            scopeOpts: scopeOptions,
            createUrl: 'ajax/reservation_save.php',
            updateUrl: 'ajax/reservation_update.php',
            deleteUrl: 'ajax/reservation_delete.php',
            checkinUrl: 'ajax/reservation_checkin.php?action=<?php echo ReservationAction::Checkin;?>
',
            checkoutUrl: 'ajax/reservation_checkin.php?action=<?php echo ReservationAction::Checkout;?>
',
            waitlistUrl: 'ajax/reservation_waitlist.php',
            userAutocompleteUrl: "ajax/autocomplete.php?type=<?php echo AutoCompleteType::User;?>
",
            groupAutocompleteUrl: "ajax/autocomplete.php?type=<?php echo AutoCompleteType::Group;?>
",
            changeUserAutocompleteUrl: "ajax/autocomplete.php?type=<?php echo AutoCompleteType::MyUsers;?>
",
            maxConcurrentUploads: '<?php echo $_smarty_tpl->getValue('MaxUploadCount');?>
',
            guestLabel: '(<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Guest'), $_smarty_tpl);?>
)',
            accessoriesUrl: 'ajax/available_accessories.php?<?php echo QueryStringKeys::START_DATE;?>
=[sd]&<?php echo QueryStringKeys::END_DATE;?>
=[ed]&<?php echo QueryStringKeys::START_TIME;?>
=[st]&<?php echo QueryStringKeys::END_TIME;?>
=[et]&<?php echo QueryStringKeys::REFERENCE_NUMBER;?>
=[rn]',
            resourcesUrl: 'ajax/unavailable_resources.php?<?php echo QueryStringKeys::SCHEDULE_ID;?>
=<?php echo $_smarty_tpl->getValue('ScheduleId');?>
&<?php echo QueryStringKeys::START_DATE;?>
=[sd]&<?php echo QueryStringKeys::END_DATE;?>
=[ed]&<?php echo QueryStringKeys::START_TIME;?>
=[st]&<?php echo QueryStringKeys::END_TIME;?>
=[et]&<?php echo QueryStringKeys::REFERENCE_NUMBER;?>
=[rn]',
            creditsUrl: 'ajax/reservation_credits.php',
            creditsEnabled: '<?php echo $_smarty_tpl->getValue('CreditsEnabled');?>
',
            emailUrl: 'ajax/reservation_email.php?<?php echo QueryStringKeys::REFERENCE_NUMBER;?>
=<?php echo $_smarty_tpl->getValue('ReferenceNumber');?>
',
            availabilityUrl: 'ajax/availability.php?<?php echo QueryStringKeys::SCHEDULE_ID;?>
=<?php echo $_smarty_tpl->getValue('ScheduleId');?>
',
            maximumResources: <?php echo (($tmp = $_smarty_tpl->getValue('MaximumResources') ?? null)===null||$tmp==='' ? 0 ?? null : $tmp);?>

        };

        var reminderOpts = {
            reminderTimeStart: '<?php echo $_smarty_tpl->getValue('ReminderTimeStart');?>
',
            reminderTimeEnd: '<?php echo $_smarty_tpl->getValue('ReminderTimeEnd');?>
',
            reminderIntervalStart: '<?php echo $_smarty_tpl->getValue('ReminderIntervalStart');?>
',
            reminderIntervalEnd: '<?php echo $_smarty_tpl->getValue('ReminderIntervalEnd');?>
'
        };

        var reservation = new Reservation(reservationOpts);
        reservation.init('<?php echo $_smarty_tpl->getValue('UserId');?>
', '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('format_date')->handle(array('date'=>$_smarty_tpl->getValue('StartDate'),'key'=>'system_datetime','timezone'=>$_smarty_tpl->getValue('Timezone')), $_smarty_tpl);?>
', '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('format_date')->handle(array('date'=>$_smarty_tpl->getValue('EndDate'),'key'=>'system_datetime','timezone'=>$_smarty_tpl->getValue('Timezone')), $_smarty_tpl);?>
');

        var reminders = new Reminder(reminderOpts);
        reminders.init();

        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Participants'), 'user');
$foreach4DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('user')->value) {
$foreach4DoElse = false;
?>
        reservation.addParticipant("<?php echo strtr((string)$_smarty_tpl->getValue('user')->FullName, array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
", "<?php echo strtr((string)$_smarty_tpl->getValue('user')->UserId, array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
");
        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>

        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Invitees'), 'user');
$foreach5DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('user')->value) {
$foreach5DoElse = false;
?>
        reservation.addInvitee("<?php echo strtr((string)$_smarty_tpl->getValue('user')->FullName, array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
", '<?php echo $_smarty_tpl->getValue('user')->UserId;?>
');
        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>

        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('ParticipatingGuests'), 'guest');
$foreach6DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('guest')->value) {
$foreach6DoElse = false;
?>
        reservation.addParticipatingGuest('<?php echo $_smarty_tpl->getValue('guest');?>
');
        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>

        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('InvitedGuests'), 'guest');
$foreach7DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('guest')->value) {
$foreach7DoElse = false;
?>
        reservation.addInvitedGuest('<?php echo $_smarty_tpl->getValue('guest');?>
');
        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>

        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Accessories'), 'accessory');
$foreach8DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('accessory')->value) {
$foreach8DoElse = false;
?>
        reservation.addAccessory(<?php echo $_smarty_tpl->getValue('accessory')->AccessoryId;?>
, <?php echo $_smarty_tpl->getValue('accessory')->QuantityReserved;?>
, "<?php echo strtr((string)$_smarty_tpl->getValue('accessory')->Name, array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
");
        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>

        reservation.addResourceGroups(<?php echo $_smarty_tpl->getValue('ResourceGroupsAsJson');?>
);

        var recurOpts = {
            repeatType: '<?php echo $_smarty_tpl->getValue('RepeatType');?>
',
            repeatInterval: '<?php echo $_smarty_tpl->getValue('RepeatInterval');?>
',
            repeatMonthlyType: '<?php echo $_smarty_tpl->getValue('RepeatMonthlyType');?>
',
            repeatWeekdays: [<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('RepeatWeekdays'), 'day');
$foreach9DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('day')->value) {
$foreach9DoElse = false;
echo $_smarty_tpl->getValue('day');?>
, <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>],
            autoSetTerminationDate: $('#referenceNumber').val() != '',
            customRepeatExclusions: ['<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('StartDate'),'key'=>'system'), $_smarty_tpl);?>
']
        };

        var recurrence = new Recurrence(recurOpts);
        recurrence.init();

        recurrence.onChange(reservation.repeatOptionsChanged);

        <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('CustomRepeatDates'), 'date');
$foreach10DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('date')->value) {
$foreach10DoElse = false;
?>
        recurrence.addCustomDate('<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('format_date')->handle(array('date'=>$_smarty_tpl->getValue('date'),'key'=>'system','timezone'=>$_smarty_tpl->getValue('Timezone')), $_smarty_tpl);?>
', '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('format_date')->handle(array('date'=>$_smarty_tpl->getValue('date'),'timezone'=>$_smarty_tpl->getValue('Timezone')), $_smarty_tpl);?>
');
        <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>

        var ajaxOptions = {
            target: '#result', // target element(s) to be updated with server response
            beforeSubmit: reservation.preSubmit, // pre-submit callback
            success: reservation.showResponse // post-submit callback
        };

        $('#form-reservation').submit(function() {
            $(this).ajaxSubmit(ajaxOptions);
            return false;
        });

        $('#userName').bindUserDetails();

        // jsPDF
        <?php $_smarty_tpl->renderSubTemplate("file:Reservation/pdf.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>
        //

        translateTooltips();

    });
    $('.modal').on('shown.bs.modal', function() {
        $(this).find('[autofocus]').focus();
    });
<?php echo '</script'; ?>
>

<?php echo '<script'; ?>
>
    function translateTooltips() {
        var resourcesContainer = document.querySelector('#reservation-resources');
        var resources = [].slice.call(resourcesContainer.querySelectorAll('[data-bs-toggle="tooltip"]'));
        resources.forEach(function(resource) {
            var tooltipType = resource.getAttribute('data-bs-title');
            if (tooltipType === 'approval') {
                var tooltipText = "<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'RequiresApproval'), $_smarty_tpl);?>
";
            }
            if (tooltipType === 'checkin') {
                var tooltipText ="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'RequiresCheckInNotification'), $_smarty_tpl);?>
";
            }
            if (tooltipType === 'autorelease') {
                var text = "<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AutoReleaseNotification','args'=>'%s'), $_smarty_tpl);?>
";
                    var tooltipText = text.replace('%s', resource.getAttribute('data-autorelease'));
                }
                resource.setAttribute('data-bs-title', tooltipText);
                new bootstrap.Tooltip(resource);
            });
        }
    <?php echo '</script'; ?>
>

    <?php $_smarty_tpl->renderSubTemplate('file:globalfooter.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
/* {block "header"} */
class Block_1644930228691b38717c5e07_27310587 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Reservation';
?>

    <?php $_smarty_tpl->renderSubTemplate('file:globalheader.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('cssFiles'=>'css/schedule.css','printCssFiles'=>'css/reservation.print.css'), (int) 0, $_smarty_current_dir);
}
}
/* {/block "header"} */
/* smarty_template_function_displayResource_2044553569691b38717a69e7_43779901 */
if (!function_exists('smarty_template_function_displayResource_2044553569691b38717a69e7_43779901')) {
function smarty_template_function_displayResource_2044553569691b38717a69e7_43779901(\Smarty\Template $_smarty_tpl,$params) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Reservation';
$params = array_merge(array('name'=>"displayResource"), $params);
foreach ($params as $key => $value) {
$_smarty_tpl->assign($key, $value);
}
?>

    <div class="resourceName rounded-1 m-1 p-1 <?php if (!$_smarty_tpl->getValue('resource')->GetColor()) {?>text-success bg-success bg-opacity-10" <?php } else { ?>"
    style="background-color:<?php echo $_smarty_tpl->getValue('resource')->GetColor();?>
;color:<?php echo $_smarty_tpl->getValue('resource')->GetTextColor();?>
" <?php }?>>
    <span class="resourceDetails" data-resourceId="<?php echo $_smarty_tpl->getValue('resource')->GetId();?>
"><?php echo $_smarty_tpl->getValue('resource')->Name;?>
</span>
    <?php if ($_smarty_tpl->getValue('resource')->GetRequiresApproval()) {?><span class="bi bi-lock-fill" data-bs-toggle="tooltip"
        data-bs-title="approval"></span><?php }?>
    <?php if ($_smarty_tpl->getValue('resource')->IsCheckInEnabled()) {?><i class="bi bi-box-arrow-in-right" data-bs-toggle="tooltip"
        data-bs-title="checkin"></i><?php }?>
    <?php if ($_smarty_tpl->getValue('resource')->IsAutoReleased()) {?><i class="bi bi-clock-history" data-bs-toggle="tooltip" data-bs-title="autorelease"
        data-autorelease="<?php echo $_smarty_tpl->getValue('resource')->GetAutoReleaseMinutes();?>
"></i><?php }?>
</div>
<?php
}}
/*/ smarty_template_function_displayResource_2044553569691b38717a69e7_43779901 */
/* {block 'reservationHeader'} */
class Block_529473018691b38717d6cb7_53772298 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Reservation';
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"CreateReservationHeading"), $_smarty_tpl);
}
}
/* {/block 'reservationHeader'} */
/* {block "submitButtons"} */
class Block_1581248999691b38717da342_86666216 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Reservation';
?>

                    <button type="button" class="btn btn-sm btn-primary save create btnCreate">
                        <i class="bi bi-check-circle"></i>
                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Create'), $_smarty_tpl);?>

                    </button>
                    <?php
}
}
/* {/block "submitButtons"} */
/* {block "submitButtons"} */
class Block_1073319162691b3871802603_00016063 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Reservation';
?>

                        <button type="button" class="btn btn-sm btn-primary save create btnCreate">
                            <i class="bi bi-check-circle"></i>
                            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Create'), $_smarty_tpl);?>
 </button>
                        <?php
}
}
/* {/block "submitButtons"} */
/* {block 'attachments'} */
class Block_352962102691b38718035b9_44200936 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Reservation';
?>

            <?php
}
}
/* {/block 'attachments'} */
/* {block "ajaxMessage"} */
class Block_1081604276691b387180a413_82034795 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Reservation';
?>

                        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'CreatingReservation'), $_smarty_tpl);?>

                        <?php
}
}
/* {/block "ajaxMessage"} */
/* {block 'extras'} */
class Block_2129279625691b387180b574_39413869 extends \Smarty\Runtime\Block
{
public function callBlock(\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Reservation';
}
}
/* {/block 'extras'} */
}

<?php
/* Smarty version 5.6.0, created on 2025-11-17 15:12:20
  from 'file:Dashboard/resource_availability.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b2d44c1d6a5_97824342',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '44d5736e4a139abe626fca9f3fc22b1eb5714b0e' => 
    array (
      0 => 'Dashboard/resource_availability.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691b2d44c1d6a5_97824342 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Dashboard';
?><div class="dashboard accordion-item shadow mb-2 availabilityDashboard" id="availabilityDashboard">
    <div class="accordion-header dashboardHeader">
        <button class="accordion-button collapsed link-primary fw-bold" type="button" data-bs-toggle="collapse"
            data-bs-target="#ResourceAvailabilityContents" aria-expanded="false"
            aria-controls="ResourceAvailabilityContents">
            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ResourceAvailability"), $_smarty_tpl);?>

        </button>
    </div>
    <div id="ResourceAvailabilityContents" class="dashboardContents accordion-collapse collapse">
        <div class="accordion-body">
            <div class="header fw-bold fs-5"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Available'), $_smarty_tpl);?>
</div>
            <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Schedules'), 's');
$foreach10DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('s')->value) {
$foreach10DoElse = false;
?>
                <?php $_smarty_tpl->assign('availability', $_smarty_tpl->getValue('Available')[$_smarty_tpl->getValue('s')->GetId()], false, NULL);?>
                <?php if (is_array($_smarty_tpl->getValue('availability')) && $_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('availability') ?? null)===null||$tmp==='' ? array() ?? null : $tmp)) > 0) {?>
                    <div class="text-body-secondary fs-4 mt-3 text-center fw-bold"><?php echo $_smarty_tpl->getValue('s')->GetName();?>
</div>
                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('availability'), 'i');
$foreach11DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('i')->value) {
$foreach11DoElse = false;
?>
                        <div class="availabilityItem row gy-2 p-2 border-bottom align-items-center">
                            <div class="col-12 col-sm-5">
                                <span class="resourceName px-2 py-1 rounded-1"
                                    <?php if ($_smarty_tpl->getValue('i')->GetColor()) {?>style="background-color:<?php echo $_smarty_tpl->getValue('i')->GetColor();?>
;color:<?php echo $_smarty_tpl->getValue('i')->GetTextColor();?>
;" <?php }?>>
                                    <i resource-id="<?php echo $_smarty_tpl->getValue('i')->ResourceId();?>
" class="resourceNameSelector bi bi-info-circle-fill"></i>
                                    <a href="<?php echo $_smarty_tpl->getValue('Path');
echo Pages::RESERVATION;?>
?<?php echo QueryStringKeys::RESOURCE_ID;?>
=<?php echo $_smarty_tpl->getValue('i')->ResourceId();?>
"
                                        resource-id="<?php echo $_smarty_tpl->getValue('i')->ResourceId();?>
" class="resourceNameSelector" <?php if ($_smarty_tpl->getValue('i')->GetColor()) {?>
                                        style="color:<?php echo $_smarty_tpl->getValue('i')->GetTextColor();?>
 <?php }?>"><?php echo $_smarty_tpl->getValue('i')->ResourceName();?>
</a>
                                </span>
                            </div>
                            <div class="availability col-12 col-sm-4">
                                <?php if ($_smarty_tpl->getValue('i')->NextTime() != null) {?>
                                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AvailableUntil'), $_smarty_tpl);?>

                                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('format_date')->handle(array('date'=>$_smarty_tpl->getValue('i')->NextTime(),'timezone'=>$_smarty_tpl->getValue('Timezone'),'key'=>'dashboard'), $_smarty_tpl);?>

                                <?php } else { ?>
                                    <span class="no-data fst-italic"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AllNoUpcomingReservations','args'=>30), $_smarty_tpl);?>
</span>
                                <?php }?>
                            </div>
                            <div class="reserveButton col-12 col-sm-3 d-grid">
                                <button class="btn btn-sm btn-primary"
                                    onclick="window.location.href='<?php echo $_smarty_tpl->getValue('Path');
echo Pages::RESERVATION;?>
?<?php echo QueryStringKeys::RESOURCE_ID;?>
=<?php echo $_smarty_tpl->getValue('i')->ResourceId();?>
'">
                                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Reserve'), $_smarty_tpl);?>

                                </button>
                            </div>
                        </div>
                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                <?php }?>
            <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>

            <?php if (( !$_smarty_tpl->hasVariable('availability') || empty($_smarty_tpl->getValue('availability')))) {?>
                <div class="no-data text-center fst-italic fs-5"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'None'), $_smarty_tpl);?>
</div>
            <?php }?>

            <div class="header fw-bold fs-5 mt-3"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Unavailable'), $_smarty_tpl);?>
</div>

            <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Schedules'), 's');
$foreach12DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('s')->value) {
$foreach12DoElse = false;
?>
                <?php $_smarty_tpl->assign('availability', $_smarty_tpl->getValue('Unavailable')[$_smarty_tpl->getValue('s')->GetId()], false, NULL);?>
                <?php if (is_array($_smarty_tpl->getValue('availability')) && $_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('availability') ?? null)===null||$tmp==='' ? array() ?? null : $tmp)) > 0) {?>
                    <div class="text-body-secondary fs-4 mt-3 text-center fw-bold"><?php echo $_smarty_tpl->getValue('s')->GetName();?>
</div>
                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('availability'), 'i');
$foreach13DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('i')->value) {
$foreach13DoElse = false;
?>
                        <div class="availabilityItem row py-2 border-bottom align-items-center">
                            <div class="col-12 col-sm-5">
                                <span class="resourceName px-2 rounded-1 <?php if (!$_smarty_tpl->getValue('i')->GetColor()) {?>bg-success bg-opacity-10<?php }?>"
                                    <?php if ($_smarty_tpl->getValue('i')->GetColor()) {?>style="background-color:<?php echo $_smarty_tpl->getValue('i')->GetColor();?>
;color:<?php echo $_smarty_tpl->getValue('i')->GetTextColor();?>
;" <?php }?>>
                                    <i resource-id="<?php echo $_smarty_tpl->getValue('i')->ResourceId();?>
" class="resourceNameSelector bi bi-info-circle-fill
                                    <?php if (!$_smarty_tpl->getValue('i')->GetColor()) {?>link-success<?php }?>"></i>
                                    <a href="<?php echo $_smarty_tpl->getValue('Path');
echo Pages::RESERVATION;?>
?<?php echo QueryStringKeys::RESOURCE_ID;?>
=<?php echo $_smarty_tpl->getValue('i')->ResourceId();?>
"
                                        resource-id="<?php echo $_smarty_tpl->getValue('i')->ResourceId();?>
"
                                        class="resourceNameSelector
                                    <?php if (!$_smarty_tpl->getValue('i')->GetColor()) {?>link-success link-underline-opacity-0 link-underline-opacity-100-hover<?php }?>"
                                        style="color:<?php echo $_smarty_tpl->getValue('i')->GetTextColor();?>
"><?php echo $_smarty_tpl->getValue('i')->ResourceName();?>
</a>
                                </span>
                            </div>
                            <div class="availability col-12 col-sm-4">
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AvailableBeginningAt'), $_smarty_tpl);?>

                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('format_date')->handle(array('date'=>$_smarty_tpl->getValue('i')->ReservationEnds(),'timezone'=>$_smarty_tpl->getValue('Timezone'),'key'=>'dashboard'), $_smarty_tpl);?>

                            </div>
                            <div class="reserveButton col-12 col-sm-3 d-grid gap-2">
                                <button class="btn btn-sm btn-primary"
                                    onclick="window.location.href='<?php echo $_smarty_tpl->getValue('Path');
echo Pages::RESERVATION;?>
?<?php echo QueryStringKeys::RESOURCE_ID;?>
=<?php echo $_smarty_tpl->getValue('i')->ResourceId();?>
&<?php echo QueryStringKeys::START_DATE;?>
=<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('format_date')->handle(array('date'=>$_smarty_tpl->getValue('i')->ReservationEnds(),'timezone'=>$_smarty_tpl->getValue('Timezone'),'key'=>'url_full'), $_smarty_tpl);?>
'">
                                    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Reserve'), $_smarty_tpl);?>

                                </button>
                            </div>
                        </div>
                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                <?php }?>
            <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>

            <?php if (( !$_smarty_tpl->hasVariable('Unavailable') || empty($_smarty_tpl->getValue('Unavailable')))) {?>
                <div class="no-data text-center fst-italic fs-5"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'None'), $_smarty_tpl);?>
</div>
            <?php }?>

            <div class="header fw-bold fs-5 mt-3"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'UnavailableAllDay'), $_smarty_tpl);?>
</div>
            <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Schedules'), 's');
$foreach14DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('s')->value) {
$foreach14DoElse = false;
?>
                <?php $_smarty_tpl->assign('availability', $_smarty_tpl->getValue('UnavailableAllDay')[$_smarty_tpl->getValue('s')->GetId()], false, NULL);?>
                <?php if (is_array($_smarty_tpl->getValue('availability')) && $_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('availability') ?? null)===null||$tmp==='' ? array() ?? null : $tmp)) > 0) {?>
                    <div class="text-body-secondary fs-4 mt-3 text-center fw-bold"><?php echo $_smarty_tpl->getValue('s')->GetName();?>
</div>
                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('availability'), 'i');
$foreach15DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('i')->value) {
$foreach15DoElse = false;
?>
                        <div class="availabilityItem row py-2 border-bottom align-items-center">
                            <div class="col-12 col-sm-5">
                                <span class="resourceName px-2 rounded-1 <?php if (!$_smarty_tpl->getValue('i')->GetColor()) {?>bg-success bg-opacity-10<?php }?>"><i
                                        resource-id="<?php echo $_smarty_tpl->getValue('i')->ResourceId();?>
" class="resourceNameSelector bi bi-info-circle-fill
                                        <?php if (!$_smarty_tpl->getValue('i')->GetColor()) {?>link-success<?php }?>"></i>
                                    <a href="<?php echo $_smarty_tpl->getValue('Path');
echo Pages::RESERVATION;?>
?<?php echo QueryStringKeys::RESOURCE_ID;?>
=<?php echo $_smarty_tpl->getValue('i')->ResourceId();?>
"
                                        resource-id="<?php echo $_smarty_tpl->getValue('i')->ResourceId();?>
"
                                        class="resourceNameSelector
                                    <?php if (!$_smarty_tpl->getValue('i')->GetColor()) {?>link-success link-underline-opacity-0 link-underline-opacity-100-hover<?php }?>"
                                        style="color:<?php echo $_smarty_tpl->getValue('i')->GetTextColor();?>
"><?php echo $_smarty_tpl->getValue('i')->ResourceName();?>
</a>
                                </span>
                            </div>
                            <div class="availability col-12 col-sm-4">
                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AvailableAt'), $_smarty_tpl);?>

                                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('format_date')->handle(array('date'=>$_smarty_tpl->getValue('i')->ReservationEnds(),'timezone'=>$_smarty_tpl->getValue('Timezone'),'key'=>'dashboard'), $_smarty_tpl);?>

                            </div>
                            <div class="reserveButton col-12 col-sm-3 d-grid gap-2">
                                <button class="btn btn-sm btn-primary"
                                    onclick="window.location.href='<?php ob_start();
echo $_smarty_tpl->getValue('Path');
$_prefixVariable1 = ob_get_clean();
echo $_prefixVariable1;
ob_start();
echo Pages::RESERVATION;
$_prefixVariable2 = ob_get_clean();
echo $_prefixVariable2;?>
?<?php ob_start();
echo QueryStringKeys::RESOURCE_ID;
$_prefixVariable3 = ob_get_clean();
echo $_prefixVariable3;?>
=<?php ob_start();
echo $_smarty_tpl->getValue('i')->ResourceId();
$_prefixVariable4 = ob_get_clean();
echo $_prefixVariable4;?>
&<?php ob_start();
echo QueryStringKeys::START_DATE;
$_prefixVariable5 = ob_get_clean();
echo $_prefixVariable5;?>
=<?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('format_date')->handle(array('date'=>$_smarty_tpl->getValue('i')->ReservationEnds(),'timezone'=>$_smarty_tpl->getValue('Timezone'),'key'=>'url_full'), $_smarty_tpl);
$_prefixVariable6 = ob_get_clean();
echo $_prefixVariable6;?>
'">
                                    <?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Reserve'), $_smarty_tpl);
$_prefixVariable7 = ob_get_clean();
echo $_prefixVariable7;?>

                                </button>
                            </div>
                        </div>
                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                <?php }?>
            <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>

            <?php if (( !$_smarty_tpl->hasVariable('UnavailableAllDay') || empty($_smarty_tpl->getValue('UnavailableAllDay')))) {?>
                <div class="no-data text-center fst-italic fs-5"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'None'), $_smarty_tpl);?>
</div>
            <?php }?>
        </div>
    </div>
</div><?php }
}

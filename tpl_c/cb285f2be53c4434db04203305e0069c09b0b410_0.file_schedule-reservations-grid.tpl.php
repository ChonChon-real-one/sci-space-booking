<?php
/* Smarty version 5.6.0, created on 2025-11-17 10:42:43
  from 'file:Schedule/schedule-reservations-grid.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691aee130d0fc3_16029661',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'cb285f2be53c4434db04203305e0069c09b0b410' => 
    array (
      0 => 'Schedule/schedule-reservations-grid.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691aee130d0fc3_16029661 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Schedule';
$_smarty_tpl->getSmarty()->getRuntime('TplFunction')->registerTplFunctions($_smarty_tpl, array (
  'displaySlot' => 
  array (
    'compiled_filepath' => 'C:\\xampp\\htdocs\\app\\tpl_c\\cb285f2be53c4434db04203305e0069c09b0b410_0.file_schedule-reservations-grid.tpl.php',
    'uid' => 'cb285f2be53c4434db04203305e0069c09b0b410',
    'call_name' => 'smarty_template_function_displaySlot_1726787872691aee12e45b09_48795628',
  ),
));
?><!-- schedule-reservations-grid.tpl -->


<?php $_smarty_tpl->assign('TodaysDate', Date::Now(), false, NULL);
$_smarty_tpl->assign('GuestViewBookable', ($_smarty_tpl->getValue('LoadViewOnly') && $_smarty_tpl->getValue('AllowGuestBooking')), false, NULL);?>
<br/>
<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('BoundDates'), 'date');
$foreach11DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('date')->value) {
$foreach11DoElse = false;
?>
    <?php $_smarty_tpl->assign('ts', $_smarty_tpl->getValue('date')->Timestamp(), false, NULL);?>
    <?php $_tmp_array = $_smarty_tpl->getValue('periods') ?? [];
if (!(is_array($_tmp_array) || $_tmp_array instanceof ArrayAccess)) {
settype($_tmp_array, 'array');
}
$_tmp_array[$_smarty_tpl->getValue('ts')] = $_smarty_tpl->getValue('DailyLayout')->GetPeriods($_smarty_tpl->getValue('date'),true);
$_smarty_tpl->assign('periods', $_tmp_array, false, NULL);?>
    <?php $_tmp_array = $_smarty_tpl->getValue('slots') ?? [];
if (!(is_array($_tmp_array) || $_tmp_array instanceof ArrayAccess)) {
settype($_tmp_array, 'array');
}
$_tmp_array[$_smarty_tpl->getValue('ts')] = $_smarty_tpl->getValue('DailyLayout')->GetPeriods($_smarty_tpl->getValue('date'),false);
$_smarty_tpl->assign('slots', $_tmp_array, false, NULL);?>
    <?php $_smarty_tpl->assign('count', $_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('periods')[$_smarty_tpl->getValue('ts')] ?? null)===null||$tmp==='' ? array() ?? null : $tmp)), false, NULL);?>
    <?php $_smarty_tpl->assign('slotCount', $_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('slots')[$_smarty_tpl->getValue('ts')] ?? null)===null||$tmp==='' ? array() ?? null : $tmp)), false, NULL);?>
    <?php if ($_smarty_tpl->getValue('count') == 0) {
continue 1;
}?>
    <?php $_smarty_tpl->assign('min', $_smarty_tpl->getValue('slots')[$_smarty_tpl->getValue('ts')][0]->BeginDate()->TimeStamp(), false, NULL);?>
    <?php $_smarty_tpl->assign('max', $_smarty_tpl->getValue('slots')[$_smarty_tpl->getValue('ts')][$_smarty_tpl->getValue('slotCount')-1]->EndDate()->TimeStamp(), false, NULL);?>
    <table class="reservations" data-min="<?php echo $_smarty_tpl->getValue('min');?>
" data-max="<?php echo $_smarty_tpl->getValue('max');?>
">
        <thead>
            <?php if ($_smarty_tpl->getValue('date')->DateEquals($_smarty_tpl->getValue('TodaysDate'))) {?>
                <tr class="today">
                <?php } else { ?>
                <tr>
                <?php }?>
                <td class="resdate"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('date'),'key'=>"schedule_daily"), $_smarty_tpl);?>
</td>
                <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('periods')[$_smarty_tpl->getValue('ts')], 'period');
$foreach12DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('period')->value) {
$foreach12DoElse = false;
?>
                    <td class="reslabel text-center" colspan="<?php echo $_smarty_tpl->getValue('period')->Span();?>
"><?php echo $_smarty_tpl->getValue('period')->Label($_smarty_tpl->getValue('date'));?>
</td>
                <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
            </tr>
        </thead>
        <tbody>
            <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Resources'), 'resource', false, NULL, 'resource_loop', array (
));
$foreach13DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('resource')->value) {
$foreach13DoElse = false;
?>
                <?php $_smarty_tpl->assign('resourceId', $_smarty_tpl->getValue('resource')->Id, false, NULL);?>
                <?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('date'),'key'=>'url'), $_smarty_tpl);
$_prefixVariable1=ob_get_clean();
$_smarty_tpl->assign('href', ((string)$_smarty_tpl->getValue('CreateReservationPage'))."?rid=".((string)$_smarty_tpl->getValue('resource')->Id)."&sid=".((string)$_smarty_tpl->getValue('ScheduleId'))."&rd=".$_prefixVariable1, false, NULL);?>
                <tr class="slots" data-resourceid="<?php echo $_smarty_tpl->getValue('resource')->GetId();?>
">
                    <td class="resourcename"
                        <?php if ($_smarty_tpl->getValue('resource')->HasColor()) {?>style="background-color:<?php echo $_smarty_tpl->getValue('resource')->GetColor();?>
 !important" <?php }?>>
                        <?php if (($_smarty_tpl->getValue('resource')->CanBook || $_smarty_tpl->getValue('GuestViewBookable')) && $_smarty_tpl->getValue('DailyLayout')->IsDateReservable($_smarty_tpl->getValue('date'))) {?>
                            <span resourceId="<?php echo $_smarty_tpl->getValue('resourceId');?>
"
                                class="d-sm-inline-block d-md-none resourceNameSelector bi bi-info-circle-fill"
                                data-show-event="click"
                                <?php if ($_smarty_tpl->getValue('resource')->HasColor()) {?>style="color:<?php echo $_smarty_tpl->getValue('resource')->GetTextColor();?>
 !important" <?php }?>></span>
                            <a href="<?php echo $_smarty_tpl->getValue('href');?>
" resourceId="<?php echo $_smarty_tpl->getValue('resource')->Id;?>
" class="resourceNameSelector"
                                <?php if ($_smarty_tpl->getValue('resource')->HasColor()) {?>style="color:<?php echo $_smarty_tpl->getValue('resource')->GetTextColor();?>
 !important"
                                <?php }?>><?php echo $_smarty_tpl->getValue('resource')->Name;?>
</a>
                        <?php } else { ?>
                            <span resourceId="<?php echo $_smarty_tpl->getValue('resource')->Id;?>
" resourceId="<?php echo $_smarty_tpl->getValue('resource')->Id;?>
" class="resourceNameSelector"
                                <?php if ($_smarty_tpl->getValue('resource')->HasColor()) {?>style="color:<?php echo $_smarty_tpl->getValue('resource')->GetTextColor();?>
 !important"
                                <?php }?>><?php echo $_smarty_tpl->getValue('resource')->Name;?>
</span>
                        <?php }?>
                    </td>
                    <?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('slots')[$_smarty_tpl->getValue('ts')], 'Slot');
$foreach14DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('Slot')->value) {
$foreach14DoElse = false;
?>
                        <?php $_smarty_tpl->assign('slotRef', ((string)$_smarty_tpl->getValue('Slot')->BeginDate()->Format('YmdHis')).((string)$_smarty_tpl->getValue('resourceId')), false, NULL);?>
                        <?php $_smarty_tpl->getSmarty()->getRuntime('TplFunction')->callTemplateFunction($_smarty_tpl, 'displaySlot', array('Slot'=>$_smarty_tpl->getValue('Slot'),'Href'=>((string)$_smarty_tpl->getValue('href')),'AccessAllowed'=>($_smarty_tpl->getValue('resource')->CanBook || $_smarty_tpl->getValue('GuestViewBookable')),'SlotRef'=>$_smarty_tpl->getValue('slotRef'),'ResourceId'=>$_smarty_tpl->getValue('resourceId')), true);?>

                    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
                </tr>
            <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
        </tbody>
    </table>
    <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);
}
/* smarty_template_function_displaySlot_1726787872691aee12e45b09_48795628 */
if (!function_exists('smarty_template_function_displaySlot_1726787872691aee12e45b09_48795628')) {
function smarty_template_function_displaySlot_1726787872691aee12e45b09_48795628(\Smarty\Template $_smarty_tpl,$params) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Schedule';
$params = array_merge(array('name'=>'displaySlot'), $params);
foreach ($params as $key => $value) {
$_smarty_tpl->assign($key, $value);
}
?>

    <?php $_smarty_tpl->getSmarty()->getRuntime('TplFunction')->callTemplateFunction($_smarty_tpl, $_smarty_tpl->getValue('DisplaySlotFactory')->GetFunction($_smarty_tpl->getValue('Slot'),$_smarty_tpl->getValue('AccessAllowed')), array('Slot'=>$_smarty_tpl->getValue('Slot'),'Href'=>$_smarty_tpl->getValue('Href'),'SlotRef'=>$_smarty_tpl->getValue('SlotRef'),'ResourceId'=>$_smarty_tpl->getValue('ResourceId')), true);?>

<?php
}}
/*/ smarty_template_function_displaySlot_1726787872691aee12e45b09_48795628 */
}

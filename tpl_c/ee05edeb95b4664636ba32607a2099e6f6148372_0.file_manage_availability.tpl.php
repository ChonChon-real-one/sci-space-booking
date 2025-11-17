<?php
/* Smarty version 5.6.0, created on 2025-11-17 19:21:32
  from 'file:Admin/Schedules/manage_availability.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b67accb4167_50362747',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ee05edeb95b4664636ba32607a2099e6f6148372' => 
    array (
      0 => 'Admin/Schedules/manage_availability.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691b67accb4167_50362747 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Admin\\Schedules';
?><div class="availableDates" data-has-availability="<?php echo $_smarty_tpl->getSmarty()->getModifierCallback('intval')($_smarty_tpl->getValue('schedule')->HasAvailability());?>
"
    data-start-date="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('schedule')->GetAvailabilityBegin(),'timezone'=>$_smarty_tpl->getValue('timezone'),'key'=>'general_date'), $_smarty_tpl);?>
"
    data-end-date="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('schedule')->GetAvailabilityEnd(),'timezone'=>$_smarty_tpl->getValue('timezone'),'key'=>'general_date'), $_smarty_tpl);?>
">
</div>

<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Available'), $_smarty_tpl);?>

<span class="propertyValue fw-bold">
    <?php if ($_smarty_tpl->getValue('schedule')->HasAvailability()) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('schedule')->GetAvailabilityBegin(),'timezone'=>$_smarty_tpl->getValue('timezone'),'key'=>'schedule_daily'), $_smarty_tpl);?>
 -
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('schedule')->GetAvailabilityEnd(),'timezone'=>$_smarty_tpl->getValue('timezone'),'key'=>'schedule_daily'), $_smarty_tpl);?>

    <?php } else { ?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AvailableAllYear'), $_smarty_tpl);?>

    <?php }?>
</span><?php }
}

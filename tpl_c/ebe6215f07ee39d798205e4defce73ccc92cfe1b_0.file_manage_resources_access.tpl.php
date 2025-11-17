<?php
/* Smarty version 5.6.0, created on 2025-11-17 15:30:19
  from 'file:Admin/Resources/manage_resources_access.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b317b909d23_54914687',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ebe6215f07ee39d798205e4defce73ccc92cfe1b' => 
    array (
      0 => 'Admin/Resources/manage_resources_access.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691b317b909d23_54914687 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Admin\\Resources';
?><div class="startNoticeAdd"
	 data-value="<?php echo $_smarty_tpl->getValue('resource')->GetMinNoticeAdd();?>
"
	 data-days="<?php echo $_smarty_tpl->getValue('resource')->GetMinNoticeAdd()->Days();?>
"
	 data-hours="<?php echo $_smarty_tpl->getValue('resource')->GetMinNoticeAdd()->Hours();?>
"
	 data-minutes="<?php echo $_smarty_tpl->getValue('resource')->GetMinNoticeAdd()->Minutes();?>
">
    <?php if ($_smarty_tpl->getValue('resource')->HasMinNoticeAdd()) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMinNotice','args'=>$_smarty_tpl->getValue('resource')->GetMinNoticeAdd()), $_smarty_tpl);?>

    <?php } else { ?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMinNoticeNone'), $_smarty_tpl);?>

    <?php }?>
</div>
<div class="startNoticeUpdate"
	 data-value="<?php echo $_smarty_tpl->getValue('resource')->GetMinNoticeUpdate();?>
"
	 data-days="<?php echo $_smarty_tpl->getValue('resource')->GetMinNoticeUpdate()->Days();?>
"
	 data-hours="<?php echo $_smarty_tpl->getValue('resource')->GetMinNoticeUpdate()->Hours();?>
"
	 data-minutes="<?php echo $_smarty_tpl->getValue('resource')->GetMinNoticeUpdate()->Minutes();?>
">
    <?php if ($_smarty_tpl->getValue('resource')->HasMinNoticeUpdate()) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMinNoticeUpdate','args'=>$_smarty_tpl->getValue('resource')->GetMinNoticeUpdate()), $_smarty_tpl);?>

    <?php } else { ?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMinNoticeNoneUpdate'), $_smarty_tpl);?>

    <?php }?>
</div>
<div class="startNoticeDelete"
	 data-value="<?php echo $_smarty_tpl->getValue('resource')->GetMinNoticeDelete();?>
"
	 data-days="<?php echo $_smarty_tpl->getValue('resource')->GetMinNoticeDelete()->Days();?>
"
	 data-hours="<?php echo $_smarty_tpl->getValue('resource')->GetMinNoticeDelete()->Hours();?>
"
	 data-minutes="<?php echo $_smarty_tpl->getValue('resource')->GetMinNoticeDelete()->Minutes();?>
">
    <?php if ($_smarty_tpl->getValue('resource')->HasMinNoticeDelete()) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMinNoticeDelete','args'=>$_smarty_tpl->getValue('resource')->GetMinNoticeDelete()), $_smarty_tpl);?>

    <?php } else { ?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMinNoticeNoneDelete'), $_smarty_tpl);?>

    <?php }?>
</div>
<div class="endNotice"
	 data-value="<?php echo $_smarty_tpl->getValue('resource')->GetMaxNotice();?>
"
	 data-days="<?php echo $_smarty_tpl->getValue('resource')->GetMaxNotice()->Days();?>
"
	 data-hours="<?php echo $_smarty_tpl->getValue('resource')->GetMaxNotice()->Hours();?>
"
	 data-minutes="<?php echo $_smarty_tpl->getValue('resource')->GetMaxNotice()->Minutes();?>
">
    <?php if ($_smarty_tpl->getValue('resource')->HasMaxNotice()) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMaxNotice','args'=>$_smarty_tpl->getValue('resource')->GetMaxNotice()), $_smarty_tpl);?>

    <?php } else { ?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMaxNoticeNone'), $_smarty_tpl);?>

    <?php }?>
</div>
<div class="requiresApproval"
	 data-value="<?php echo $_smarty_tpl->getValue('resource')->GetRequiresApproval();?>
">
    <?php if ($_smarty_tpl->getValue('resource')->GetRequiresApproval()) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceRequiresApproval'), $_smarty_tpl);?>

    <?php } else { ?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceRequiresApprovalNone'), $_smarty_tpl);?>

    <?php }?>
</div>
<div class="autoAssign"
	 data-value="<?php echo $_smarty_tpl->getValue('resource')->GetAutoAssign();?>
">
    <?php if ($_smarty_tpl->getValue('resource')->GetAutoAssign()) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourcePermissionAutoGranted'), $_smarty_tpl);?>

    <?php } else { ?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourcePermissionNotAutoGranted'), $_smarty_tpl);?>

    <?php }?>
</div>
<div class="enableCheckin"
	 data-value="<?php echo $_smarty_tpl->getValue('resource')->IsCheckInEnabled();?>
">
    <?php if ($_smarty_tpl->getValue('resource')->IsCheckInEnabled()) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'RequiresCheckInNotification'), $_smarty_tpl);?>

    <?php } else { ?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'NoCheckInRequiredNotification'), $_smarty_tpl);?>

    <?php }?>
</div>
<div class="autoRelease"
	 data-value="<?php echo $_smarty_tpl->getValue('resource')->GetAutoReleaseMinutes();?>
">
    <?php if ($_smarty_tpl->getValue('resource')->IsAutoReleased()) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AutoReleaseNotification','args'=>$_smarty_tpl->getValue('resource')->GetAutoReleaseMinutes()), $_smarty_tpl);?>

    <?php }?>
</div>
<div class="allowConcurrent"
	 data-allow-concurrent="<?php echo $_smarty_tpl->getValue('resource')->GetAllowConcurrentReservations();?>
"
	 data-max-concurrent="<?php echo $_smarty_tpl->getValue('resource')->GetMaxConcurrentReservations();?>
">
    <?php if ($_smarty_tpl->getValue('resource')->GetAllowConcurrentReservations()) {?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceConcurrentReservations','args'=>$_smarty_tpl->getValue('resource')->GetMaxConcurrentReservations()), $_smarty_tpl);?>

    <?php } else { ?>
        <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceConcurrentReservationsNone'), $_smarty_tpl);?>

    <?php }?>
</div>
<?php }
}

<?php
/* Smarty version 5.6.0, created on 2025-11-17 15:30:19
  from 'file:Admin/Resources/manage_resources_duration.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b317b3c00f1_39105509',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '7c397f397a3b17ff685d201490f86ab522144490' => 
    array (
      0 => 'Admin/Resources/manage_resources_duration.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691b317b3c00f1_39105509 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Admin\\Resources';
?><div class="minDuration"
	 data-value="<?php echo $_smarty_tpl->getValue('resource')->GetMinLength();?>
"
	 data-days="<?php echo $_smarty_tpl->getValue('resource')->GetMinLength()->Days();?>
"
	 data-hours="<?php echo $_smarty_tpl->getValue('resource')->GetMinLength()->Hours();?>
"
	 data-minutes="<?php echo $_smarty_tpl->getValue('resource')->GetMinLength()->Minutes();?>
">
	<?php if ($_smarty_tpl->getValue('resource')->HasMinLength()) {?>
		<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMinLength','args'=>$_smarty_tpl->getValue('resource')->GetMinLength()), $_smarty_tpl);?>

	<?php } else { ?>
		<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMinLengthNone'), $_smarty_tpl);?>

	<?php }?>
</div>

<div class="maxDuration"
	 data-value="<?php echo $_smarty_tpl->getValue('resource')->GetMaxLength();?>
"
	 data-days="<?php echo $_smarty_tpl->getValue('resource')->GetMaxLength()->Days();?>
"
	 data-hours="<?php echo $_smarty_tpl->getValue('resource')->GetMaxLength()->Hours();?>
"
	 data-minutes="<?php echo $_smarty_tpl->getValue('resource')->GetMaxLength()->Minutes();?>
">
	<?php if ($_smarty_tpl->getValue('resource')->HasMaxLength()) {?>
		<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMaxLength','args'=>$_smarty_tpl->getValue('resource')->GetMaxLength()), $_smarty_tpl);?>

	<?php } else { ?>
		<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceMaxLengthNone'), $_smarty_tpl);?>

	<?php }?>
</div>

<div class="bufferTime"
	 data-value="<?php echo $_smarty_tpl->getValue('resource')->GetBufferTime();?>
"
	 data-days="<?php echo $_smarty_tpl->getValue('resource')->GetBufferTime()->Days();?>
"
	 data-hours="<?php echo $_smarty_tpl->getValue('resource')->GetBufferTime()->Hours();?>
"
	 data-minutes="<?php echo $_smarty_tpl->getValue('resource')->GetBufferTime()->Minutes();?>
">
	<?php if ($_smarty_tpl->getValue('resource')->HasBufferTime()) {?>
		<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceBufferTime','args'=>$_smarty_tpl->getValue('resource')->GetBufferTime()), $_smarty_tpl);?>

	<?php } else { ?>
		<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceBufferTimeNone'), $_smarty_tpl);?>

	<?php }?>
</div>

<div class="allowMultiDay"
	 data-value="<?php echo $_smarty_tpl->getValue('resource')->GetAllowMultiday();?>
">
	<?php if ($_smarty_tpl->getValue('resource')->GetAllowMultiday()) {?>
		<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceAllowMultiDay'), $_smarty_tpl);?>

	<?php } else { ?>
		<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ResourceNotAllowMultiDay'), $_smarty_tpl);?>

	<?php }?>
</div>
<?php }
}

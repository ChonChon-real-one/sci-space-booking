<?php
/* Smarty version 5.6.0, created on 2025-11-17 16:51:02
  from 'file:Calendar/calendar.subscription.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b4466c000d8_42940181',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'da1be5cac467c503de6fc78411e8de7bbd723c68' => 
    array (
      0 => 'Calendar/calendar.subscription.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691b4466c000d8_42940181 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Calendar';
?><div id="calendarSubscription" class="calendar-subscription text-end">
    <?php if ($_smarty_tpl->getValue('IsSubscriptionAllowed') && $_smarty_tpl->getValue('IsSubscriptionEnabled')) {?>
        <a id="subscribeToCalendar" class="link-primary" href="<?php echo $_smarty_tpl->getValue('SubscriptionUrl');?>
">
            <i class="bi bi-calendar-heart me-1"></i><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'SubscribeToCalendar'), $_smarty_tpl);?>
</a>
        <br />
        URL:
        <span class="note fst-italic text-secondary"><?php echo $_smarty_tpl->getValue('SubscriptionUrl');?>
</span>
    <?php }?>
</div><?php }
}

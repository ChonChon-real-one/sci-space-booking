<?php
/* Smarty version 5.6.0, created on 2025-11-17 10:49:41
  from 'file:Calendar/mycalendar.subscription.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691aefb5506281_11601304',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '8a2b442e4086ee8c20c94b3833e26f2ad9a61610' => 
    array (
      0 => 'Calendar/mycalendar.subscription.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691aefb5506281_11601304 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Calendar';
?><div id="calendarSubscription" class="calendar-subscription text-end">
    <?php if ($_smarty_tpl->getValue('IsSubscriptionAllowed') && $_smarty_tpl->getValue('IsSubscriptionEnabled')) {?>
        <a href="#" id="turnOffSubscription" class="link-primary d-none"><i class="bi bi-toggle-off"></i>
            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'TurnOffSubscription'), $_smarty_tpl);?>

        </a>
        <?php if ($_smarty_tpl->getValue('IsSubscriptionEnabled')) {?>
            <a id="subscribeToCalendar" href="<?php echo $_smarty_tpl->getValue('SubscriptionUrl');?>
" class="link-primary"><i class="bi bi-calendar-heart"></i>
                <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'SubscribeToCalendar'), $_smarty_tpl);?>

            </a>
            <br />
            URL:
            <span class="note fst-italic text-secondary"><?php echo $_smarty_tpl->getValue('SubscriptionUrl');?>
</span>
        <?php }?>
    <?php } elseif ($_smarty_tpl->getValue('IsSubscriptionEnabled')) {?>
        <a href="#" id="turnOnSubscription" class="link-primary"><i class="bi bi-toggle-on"></i>
            <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'TurnOnSubscription'), $_smarty_tpl);?>

        </a>
    <?php }?>
</div><?php }
}

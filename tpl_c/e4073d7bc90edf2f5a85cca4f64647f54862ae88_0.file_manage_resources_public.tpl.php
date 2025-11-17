<?php
/* Smarty version 5.6.0, created on 2025-11-17 15:30:20
  from 'file:Admin/Resources/manage_resources_public.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b317c16bd98_64834459',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e4073d7bc90edf2f5a85cca4f64647f54862ae88' => 
    array (
      0 => 'Admin/Resources/manage_resources_public.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691b317c16bd98_64834459 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Admin\\Resources';
if ($_smarty_tpl->getValue('resource')->GetIsCalendarSubscriptionAllowed() && $_smarty_tpl->getValue('modeEdit')) {?>
    <span>Resource Display</span>
    <a href="<?php echo $_smarty_tpl->getValue('ScriptUrl');?>
/<?php echo Pages::DISPLAY_RESOURCE;?>
?<?php echo QueryStringKeys::RESOURCE_ID;?>
=<?php echo $_smarty_tpl->getValue('resource')->GetPublicId();?>
"
        class="link-primary"><?php echo $_smarty_tpl->getValue('ScriptUrl');?>
/<?php echo Pages::DISPLAY_RESOURCE;?>
?<?php echo QueryStringKeys::RESOURCE_ID;?>
=<?php echo $_smarty_tpl->getValue('resource')->GetPublicId();?>
</a>
<?php } elseif ($_smarty_tpl->getValue('resource')->GetIsCalendarSubscriptionAllowed() && !$_smarty_tpl->getValue('modeEdit')) {?>
    <div><a class="update disableSubscription subscriptionButton link-primary"
            href="#"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'TurnOffSubscription'), $_smarty_tpl);?>
</a>
    </div>
    <div>
        <i class="bi bi-calendar link-primary"></i>
        <a target="_blank" href="<?php echo $_smarty_tpl->getValue('resource')->GetSubscriptionUrl()->GetWebcalUrl();?>
" class="link-primary"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'SubscribeToCalendar'), $_smarty_tpl);?>
</a>
        <div class="vr mx-1"></div>
        <i class="bi bi-rss-fill link-primary"></i>
        <a target="_blank" href="<?php echo $_smarty_tpl->getValue('resource')->GetSubscriptionUrl()->GetAtomUrl();?>
" class="link-primary">Atom</a>
        <div class="vr mx-1"></div>
        <i class="bi bi-display link-primary"></i>
        <a href="<?php echo $_smarty_tpl->getValue('ScriptUrl');?>
/<?php echo Pages::DISPLAY_RESOURCE;?>
?<?php echo QueryStringKeys::RESOURCE_ID;?>
=<?php echo $_smarty_tpl->getValue('resource')->GetPublicId();?>
"
            class="link-primary">Display</a>
    </div>
    <div>
        <span><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'PublicId'), $_smarty_tpl);?>
</span>
        <span class="propertyValue fw-bold"><?php echo $_smarty_tpl->getValue('resource')->GetPublicId();?>
</span>
    </div>
<?php } elseif (!$_smarty_tpl->getValue('resource')->GetIsCalendarSubscriptionAllowed() && !$_smarty_tpl->getValue('modeEdit')) {?>
    <div>
        <a class="update enableSubscription subscriptionButton link-primary" href="#"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'TurnOnSubscription'), $_smarty_tpl);?>
</a>
    </div>
<?php } else { ?>
    <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'None'), $_smarty_tpl);?>

<?php }
}
}

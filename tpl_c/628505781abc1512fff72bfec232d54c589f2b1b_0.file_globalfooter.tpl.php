<?php
/* Smarty version 5.6.0, created on 2025-11-17 10:28:34
  from 'file:globalfooter.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691aeac2ca2c98_41590995',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '628505781abc1512fff72bfec232d54c589f2b1b' => 
    array (
      0 => 'globalfooter.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691aeac2ca2c98_41590995 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl';
?>	</div><!-- close main-->
	<div id="button-up" class="bg-primary rounded-circle text-white">
		<i class="bi bi-chevron-double-up" aria-hidden="true"></i>
	</div>
	<footer class="bg-light border-top text-center pt-2">
		<div><a class="link-primary" href="<?php echo $_smarty_tpl->getValue('CompanyUrl');?>
"><?php echo $_smarty_tpl->getValue('CompanyName');?>
</a></div>
		<div><a class="link-primary" href="https://github.com/LibreBooking/app">LibreBooking - GPLv3
				v<?php echo $_smarty_tpl->getValue('Version');?>
</a></div>
	</footer>

	<?php echo '<script'; ?>
 type="text/javascript">
		init();
	<?php echo '</script'; ?>
>

	<?php if (!( !$_smarty_tpl->hasVariable('GoogleAnalyticsTrackingId') || empty($_smarty_tpl->getValue('GoogleAnalyticsTrackingId')))) {?>
		<!-- Google tag (gtag.js) - Google Analytics -->
		<?php echo '<script'; ?>
 async src="https://www.googletagmanager.com/gtag/js?id=<?php echo $_smarty_tpl->getValue('GoogleAnalyticsTrackingId');?>
"><?php echo '</script'; ?>
>
		
			<?php echo '<script'; ?>
>
				window.dataLayer = window.dataLayer || [];
				function gtag(){dataLayer.push(arguments);}
				gtag('js', new Date());
			
			gtag('config', '<?php echo $_smarty_tpl->getValue('GoogleAnalyticsTrackingId');?>
');
		<?php echo '</script'; ?>
>
	<?php }?>

	</body>

</html><?php }
}

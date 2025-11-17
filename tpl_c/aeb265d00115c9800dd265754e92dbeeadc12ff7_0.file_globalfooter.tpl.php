<?php
/* Smarty version 5.6.0, created on 2025-11-17 15:12:37
  from 'file:globalfooter.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b2d559fb981_51133149',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'aeb265d00115c9800dd265754e92dbeeadc12ff7' => 
    array (
      0 => 'globalfooter.tpl',
      1 => 1763377375,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691b2d559fb981_51133149 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl';
?>	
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

<?php
/* Smarty version 5.6.0, created on 2025-11-17 10:42:22
  from 'file:Dashboard/announcements.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691aedfe35ac88_71389563',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'b759097d6f91fe799e83c2cc63b728f4f31c9099' => 
    array (
      0 => 'Dashboard/announcements.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691aedfe35ac88_71389563 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Dashboard';
?><div class="accordion-item shadow mb-2" id="announcementsDashboard">
	<div class="accordion-header dashboardHeader">
		<button class="accordion-button collapsed link-primary fw-bold" type="button" data-bs-toggle="collapse"
			data-bs-target="#announcementsContents" aria-expanded="false" aria-controls="announcementsContents">
			<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Announcements"), $_smarty_tpl);?>
 <span
				class="badge bg-primary ms-1"><?php echo $_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('Announcements') ?? null)===null||$tmp==='' ? array() ?? null : $tmp));?>
</span>
		</button>
	</div>
	<div id="announcementsContents" class="accordion-collapse collapse">
		<div class="accordion-body">
			<div class="announcementContent">
				<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Announcements'), 'each');
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('each')->value) {
$foreach1DoElse = false;
?>
					<div class="border-bottom py-2"><?php echo nl2br((string) $_smarty_tpl->getSmarty()->getModifierCallback('url2link')($_smarty_tpl->getSmarty()->getModifierCallback('html_entity_decode')($_smarty_tpl->getValue('each')->Text())), (bool) 1);?>
</div>
				<?php
}
if ($foreach1DoElse) {
?>
					<p class="noresults text-center fst-italic fs-5"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"NoAnnouncements"), $_smarty_tpl);?>
</p>
				<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
				</ul>
			</div>
		</div>
	</div>
</div><?php }
}

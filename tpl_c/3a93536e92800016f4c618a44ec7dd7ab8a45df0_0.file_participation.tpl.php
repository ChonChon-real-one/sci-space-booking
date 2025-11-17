<?php
/* Smarty version 5.6.0, created on 2025-11-17 18:50:14
  from 'file:MyAccount/participation.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b6056a1c6f3_15517093',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '3a93536e92800016f4c618a44ec7dd7ab8a45df0' => 
    array (
      0 => 'MyAccount/participation.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:globalheader.tpl' => 1,
    'file:javascript-includes.tpl' => 1,
    'file:globalfooter.tpl' => 1,
  ),
))) {
function content_691b6056a1c6f3_15517093 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\MyAccount';
$_smarty_tpl->renderSubTemplate('file:globalheader.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div class="page-participation">
	<?php if (!( !$_smarty_tpl->hasVariable('result') || empty($_smarty_tpl->getValue('result')))) {?>
		<div><?php echo $_smarty_tpl->getValue('result');?>
</div>
	<?php }?>

	<div id="jsonResult" class="error "></div>

	<div id="participation-box" class="default-box card shadow">
		<div class="card-body">
			<h1 class="text-center border-bottom mb-3"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'OpenInvitations'), $_smarty_tpl);?>

				<span class="badge bg-primary"><?php echo $_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('Reservations') ?? null)===null||$tmp==='' ? array() ?? null : $tmp));?>
</span>
			</h1>

			<table class="table table-hover table-striped align-middle participation">
				<thead>
					<tr>
						<td><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ReservationTitle"), $_smarty_tpl);?>
</td>
						<td><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Date"), $_smarty_tpl);?>
</td>
						<td><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Owner"), $_smarty_tpl);?>
</td>
						<td><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Resource"), $_smarty_tpl);?>
</td>
						<td><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Accept"), $_smarty_tpl);?>
/<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Decline"), $_smarty_tpl);?>
</td>
					</tr>
				</thead>
				<tbody>
					<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Reservations'), 'reservation', false, NULL, 'invitations', array (
  'index' => true,
));
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('reservation')->value) {
$foreach0DoElse = false;
$_smarty_tpl->tpl_vars['__smarty_foreach_invitations']->value['index']++;
?>
						<?php $_smarty_tpl->assign('referenceNumber', $_smarty_tpl->getValue('reservation')->ReferenceNumber, false, NULL);?>
						<tr>
							<td><?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"NoTitleLabel"), $_smarty_tpl);
$_prefixVariable1 = ob_get_clean();
echo (($tmp = $_smarty_tpl->getValue('reservation')->Title ?? null)===null||$tmp==='' ? $_prefixVariable1 ?? null : $tmp);?>

							</td>
							<td>
								<a href="<?php echo Pages::RESERVATION;?>
?<?php echo QueryStringKeys::REFERENCE_NUMBER;?>
=<?php echo $_smarty_tpl->getValue('referenceNumber');?>
"
									class="reservation link-primary" referenceNumber="<?php echo $_smarty_tpl->getValue('referenceNumber');?>
">
									<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('reservation')->StartDate->ToTimezone($_smarty_tpl->getValue('Timezone')),'key'=>'dashboard'), $_smarty_tpl);?>

									- <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('reservation')->EndDate->ToTimezone($_smarty_tpl->getValue('Timezone')),'key'=>'dashboard'), $_smarty_tpl);?>
</a>
							</td>
							<td>
								<?php echo $_smarty_tpl->getValue('reservation')->OwnerFirstName;?>
 <?php echo $_smarty_tpl->getValue('reservation')->OwnerLastName;?>

							</td>
							<td>
								<?php echo $_smarty_tpl->getValue('reservation')->ResourceName;?>

							</td>
							<td class="actions row<?php echo ($_smarty_tpl->getValue('__smarty_foreach_invitations')['index'] ?? null)%2;?>
">
								<input type="hidden" value="<?php echo $_smarty_tpl->getValue('referenceNumber');?>
" class="referenceNumber" />
								<button value="<?php echo InvitationAction::Accept;?>
"
									class="btn btn-primary btn-sm participationAction"><i
										class="bi bi-check-circle-fill me-1"></i><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Accept"), $_smarty_tpl);?>
</button>
								<button value="<?php echo InvitationAction::Decline;?>
"
									class="btn btn-danger btn-sm participationAction"><i
										class="bi bi-x-circle-fill me-1"></i><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Decline"), $_smarty_tpl);?>
</button>
							</td>
						</tr>
											<?php
}
if ($foreach0DoElse) {
?>
						<tr class="no-data">
							<td colspan="5" class="noresults text-center fst-italic fs-5"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'None'), $_smarty_tpl);?>
</td>
						</tr>
					<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
				</tbody>
			</table>
		</div>
	</div>
	<div class="dialog" style="display:none;">

	</div>

	<?php $_smarty_tpl->renderSubTemplate("file:javascript-includes.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>
	<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"reservationPopup.js"), $_smarty_tpl);?>

	<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('jsfile')->handle(array('src'=>"participation.js"), $_smarty_tpl);?>


	<?php echo '<script'; ?>
 type="text/javascript">
		$(document).ready(function() {

			var participationOptions = {
				responseType: 'json'
			};

			var participation = new Participation(participationOptions);
			participation.initParticipation();
		});
	<?php echo '</script'; ?>
>

</div>
<?php $_smarty_tpl->renderSubTemplate('file:globalfooter.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}

<?php
/* Smarty version 5.6.0, created on 2025-11-17 10:42:22
  from 'file:Dashboard/upcoming_reservations.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691aedfe879cb1_01407200',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '6e420d4b89a9dcdefc349c74a5fbe7a255e26818' => 
    array (
      0 => 'Dashboard/upcoming_reservations.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:Dashboard/dashboard_reservation.tpl' => 4,
  ),
))) {
function content_691aedfe879cb1_01407200 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Dashboard';
?><div class="upcomingReservationsDashboard accordion-item shadow mb-2" id="upcomingReservationsDashboard">
	<div class="accordion-header dashboardHeader">
		<button class="accordion-button collapsed link-primary fw-bold" type="button" data-bs-toggle="collapse"
			data-bs-target="#UpcomingReservationsContents" aria-expanded="false"
			aria-controls="UpcomingReservationsContents">
			<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"UpcomingReservations"), $_smarty_tpl);?>
<span class="badge bg-primary ms-1"><?php echo $_smarty_tpl->getValue('Total');?>
</span>
		</button>
	</div>
	<div id="UpcomingReservationsContents" class="accordion-collapse collapse">
		<div class="accordion-body">
			<?php if ($_smarty_tpl->getValue('Total') > 0) {?>
				<div>
					<div class="timespan bg-warning border-bottom p-1 fw-medium fst-italic">
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Today"), $_smarty_tpl);?>
 (<?php echo $_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('TodaysReservations') ?? null)===null||$tmp==='' ? array() ?? null : $tmp));?>
)
					</div>
					<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('TodaysReservations'), 'reservation');
$foreach6DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('reservation')->value) {
$foreach6DoElse = false;
?>
						<?php $_smarty_tpl->renderSubTemplate('file:Dashboard/dashboard_reservation.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('reservation'=>$_smarty_tpl->getValue('reservation'),'allowCheckin'=>$_smarty_tpl->getValue('allowCheckin'),'allowCheckout'=>$_smarty_tpl->getValue('allowCheckout')), (int) 0, $_smarty_current_dir);
?>
					<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>

					<div class="timespan bg-warning border-bottom p-1 fw-medium fst-italic">
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Tomorrow"), $_smarty_tpl);?>
 (<?php echo $_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('TomorrowsReservations') ?? null)===null||$tmp==='' ? array() ?? null : $tmp));?>
)
					</div>
					<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('TomorrowsReservations'), 'reservation');
$foreach7DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('reservation')->value) {
$foreach7DoElse = false;
?>
						<?php $_smarty_tpl->renderSubTemplate('file:Dashboard/dashboard_reservation.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('reservation'=>$_smarty_tpl->getValue('reservation'),'allowCheckin'=>$_smarty_tpl->getValue('allowCheckin'),'allowCheckout'=>$_smarty_tpl->getValue('allowCheckout')), (int) 0, $_smarty_current_dir);
?>
					<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>

					<div class="timespan bg-warning border-bottom p-1 fw-medium fst-italic">
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"LaterThisWeek"), $_smarty_tpl);?>
 (<?php echo $_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('ThisWeeksReservations') ?? null)===null||$tmp==='' ? array() ?? null : $tmp));?>
)
					</div>
					<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('ThisWeeksReservations'), 'reservation');
$foreach8DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('reservation')->value) {
$foreach8DoElse = false;
?>
						<?php $_smarty_tpl->renderSubTemplate('file:Dashboard/dashboard_reservation.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('reservation'=>$_smarty_tpl->getValue('reservation'),'allowCheckin'=>$_smarty_tpl->getValue('allowCheckin'),'allowCheckout'=>$_smarty_tpl->getValue('allowCheckout')), (int) 0, $_smarty_current_dir);
?>
					<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>

					<div class="timespan bg-warning border-bottom p-1 fw-medium fst-italic">
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"NextWeek"), $_smarty_tpl);?>
 (<?php echo $_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('NextWeeksReservations') ?? null)===null||$tmp==='' ? array() ?? null : $tmp));?>
)
					</div>
					<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('NextWeeksReservations'), 'reservation');
$foreach9DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('reservation')->value) {
$foreach9DoElse = false;
?>
						<?php $_smarty_tpl->renderSubTemplate('file:Dashboard/dashboard_reservation.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('reservation'=>$_smarty_tpl->getValue('reservation'),'allowCheckin'=>$_smarty_tpl->getValue('allowCheckin'),'allowCheckout'=>$_smarty_tpl->getValue('allowCheckout')), (int) 0, $_smarty_current_dir);
?>
					<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
				</div>
			<?php } else { ?>
				<p class="noresults text-center fst-italic fs-5"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"NoUpcomingReservations"), $_smarty_tpl);?>
</p>
			<?php }?>
		</div>

		<form id="form-checkin" method="post">
			<input type="hidden" id="referenceNumber" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'REFERENCE_NUMBER'), $_smarty_tpl);?>
 />
			<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('csrf_token')->handle(array(), $_smarty_tpl);?>

		</form>

									</div>
</div><?php }
}

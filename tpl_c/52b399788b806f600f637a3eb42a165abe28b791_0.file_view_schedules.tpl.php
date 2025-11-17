<?php
/* Smarty version 5.6.0, created on 2025-11-17 19:21:31
  from 'file:../tpl/Admin/Schedules/view_schedules.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b67abd21671_09969341',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '52b399788b806f600f637a3eb42a165abe28b791' => 
    array (
      0 => '../tpl/Admin/Schedules/view_schedules.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
    'file:globalheader.tpl' => 1,
    'file:Admin/Schedules/manage_availability.tpl' => 1,
    'file:Admin/Schedules/manage_peak_times.tpl' => 1,
    'file:javascript-includes.tpl' => 1,
    'file:globalfooter.tpl' => 1,
  ),
))) {
function content_691b67abd21671_09969341 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Admin\\Schedules';
$_smarty_tpl->getSmarty()->getRuntime('TplFunction')->registerTplFunctions($_smarty_tpl, array (
  'display_periods' => 
  array (
    'compiled_filepath' => 'C:\\xampp\\htdocs\\app\\tpl_c\\52b399788b806f600f637a3eb42a165abe28b791_0.file_view_schedules.tpl.php',
    'uid' => '52b399788b806f600f637a3eb42a165abe28b791',
    'call_name' => 'smarty_template_function_display_periods_793812512691b67ab837405_33272781',
  ),
));
$_smarty_tpl->renderSubTemplate('file:globalheader.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('DataTable'=>true), (int) 0, $_smarty_current_dir);
?>

<div id="page-manage-schedules" class="admin-page">

	<div class="border-bottom mb-3 clearfix">
		<h1 class="float-start"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ManageSchedules'), $_smarty_tpl);?>
</h1>
	</div>

	<div class="card shadow" id="list-schedules-panel">
		<div class="card-body" id="scheduleList">
			<div class="accordion" id="scheduleAccordion">
				<?php $_smarty_tpl->assign('tableIdFilter', 'schedulesViewTable', false, NULL);?>
				<table class="table table-borderless w-100" id="<?php echo $_smarty_tpl->getValue('tableIdFilter');?>
">
					<thead class="d-none">
						<tr>
							<th><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"AllSchedules"), $_smarty_tpl);?>
</th>
						</tr>
					</thead>
					<tbody>
						<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Schedules'), 'schedule');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('schedule')->value) {
$foreach0DoElse = false;
?>
							<tr>
								<td>
									<?php $_smarty_tpl->assign('id', $_smarty_tpl->getValue('schedule')->GetId(), false, NULL);?>
									<?php $_smarty_tpl->getSmarty()->getRuntime('Capture')->open($_smarty_tpl, 'daysVisible', null, null);?>
										<span class='fw-bold'><?php echo $_smarty_tpl->getValue('schedule')->GetDaysVisible();?>
</span>
									<?php $_smarty_tpl->getSmarty()->getRuntime('Capture')->close($_smarty_tpl);?>
									<?php $_smarty_tpl->assign('dayOfWeek', $_smarty_tpl->getValue('schedule')->GetWeekdayStart(), false, NULL);?>
									<?php $_smarty_tpl->getSmarty()->getRuntime('Capture')->open($_smarty_tpl, 'dayName', null, null);?>
										<span
											class='fw-bold'><?php if ($_smarty_tpl->getValue('dayOfWeek') == Schedule::Today) {
echo $_smarty_tpl->getValue('Today');
} else {
echo $_smarty_tpl->getValue('DayNames')[$_smarty_tpl->getValue('dayOfWeek')];
}?></span>
									<?php $_smarty_tpl->getSmarty()->getRuntime('Capture')->close($_smarty_tpl);?>
									<div class="accordion-item">
										<h2 class="accordion-header">
											<button class="accordion-button" type="button" data-bs-toggle="collapse"
												data-bs-target="#panel<?php echo $_smarty_tpl->getValue('id');?>
" aria-expanded="true"
												aria-controls="panel<?php echo $_smarty_tpl->getValue('id');?>
">
												<?php echo $_smarty_tpl->getValue('schedule')->GetName();?>

											</button>
										</h2>
										<div id="panel<?php echo $_smarty_tpl->getValue('id');?>
" class="accordion-collapse collapse show">
											<div class="accordion-body">
												<div class="scheduleDetails row">
													<div class="col-12 col-sm-6">
														<div class="fw-bold"><?php echo $_smarty_tpl->getValue('schedule')->GetName();?>
</div>

														<div>
															<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"LayoutDescription",'args'=>((string)$_smarty_tpl->getSmarty()->getRuntime('Capture')->getBuffer($_smarty_tpl, 'dayName')).",
														".((string)$_smarty_tpl->getSmarty()->getRuntime('Capture')->getBuffer($_smarty_tpl, 'daysVisible'))), $_smarty_tpl);?>
</div>

														<div><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ScheduleAdministrator'), $_smarty_tpl);?>

															<span
																class="fw-bold"><?php echo ($_smarty_tpl->getValue('GroupLookup')[$_smarty_tpl->getValue('schedule')->GetAdminGroupId()]) ? $_smarty_tpl->getValue('GroupLookup')[$_smarty_tpl->getValue('schedule')->GetAdminGroupId()]->Name : 'None';?>

															</span>
														</div>

														<div class="">
															<?php $_smarty_tpl->renderSubTemplate("file:Admin/Schedules/manage_availability.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('schedule'=>$_smarty_tpl->getValue('schedule'),'timezone'=>$_smarty_tpl->getValue('Timezone')), (int) 0, $_smarty_current_dir);
?>
														</div>

														<div class="maximumConcurrentContainer">
															<?php if ($_smarty_tpl->getValue('schedule')->EnforceConcurrentReservationMaximum()) {?>
																<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ScheduleConcurrentMaximum','args'=>$_smarty_tpl->getValue('schedule')->GetTotalConcurrentReservations()), $_smarty_tpl);?>

															<?php } else { ?>
																<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ScheduleConcurrentMaximumNone'), $_smarty_tpl);?>

															<?php }?>
														</div>

														<div class="resourcesPerReservationContainer">
															<?php if ($_smarty_tpl->getValue('schedule')->EnforceMaxResourcesPerReservation()) {?>
																<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ScheduleResourcesPerReservationMaximum','args'=>$_smarty_tpl->getValue('schedule')->GetMaxResourcesPerReservation()), $_smarty_tpl);?>

															<?php } else { ?>
																<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ScheduleResourcesPerReservationNone'), $_smarty_tpl);?>

															<?php }?>
														</div>

														<div>
															<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'DefaultStyle'), $_smarty_tpl);?>

															<span
																class="fw-bold"><?php echo $_smarty_tpl->getValue('StyleNames')[$_smarty_tpl->getValue('schedule')->GetDefaultStyle()];?>
</span>
														</div>

														<?php if ($_smarty_tpl->getValue('CreditsEnabled')) {?>
															<span><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'PeakTimes'), $_smarty_tpl);?>
</span>
															<div class="fw-bold">
																<?php $_smarty_tpl->renderSubTemplate("file:Admin/Schedules/manage_peak_times.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('Layout'=>$_smarty_tpl->getValue('Layouts')[$_smarty_tpl->getValue('id')],'Months'=>$_smarty_tpl->getValue('Months'),'DayNames'=>$_smarty_tpl->getValue('DayNames')), (int) 0, $_smarty_current_dir);
?>
															</div>
														<?php }?>

														<div><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Resources'), $_smarty_tpl);?>

															<span class="fw-bold">
																<?php if ($_smarty_tpl->getSmarty()->getModifierCallback('array_key_exists')($_smarty_tpl->getValue('id'),$_smarty_tpl->getValue('Resources'))) {?>
																	<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Resources')[$_smarty_tpl->getValue('id')], 'r', false, NULL, 'resources_loop', array (
  'last' => true,
  'iteration' => true,
  'total' => true,
));
$foreach1DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('r')->value) {
$foreach1DoElse = false;
$_smarty_tpl->tpl_vars['__smarty_foreach_resources_loop']->value['iteration']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_resources_loop']->value['last'] = $_smarty_tpl->tpl_vars['__smarty_foreach_resources_loop']->value['iteration'] === $_smarty_tpl->tpl_vars['__smarty_foreach_resources_loop']->value['total'];
?>
																		<?php echo htmlspecialchars((string)$_smarty_tpl->getValue('r')->GetName(), ENT_QUOTES, 'UTF-8', true);
if (!($_smarty_tpl->getValue('__smarty_foreach_resources_loop')['last'] ?? null)) {?>,
																		<?php }?>
																	<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
																<?php } else { ?>
																	<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'None'), $_smarty_tpl);?>

																<?php }?>
															</span>
														</div>

														<?php if ($_smarty_tpl->getValue('schedule')->GetIsCalendarSubscriptionAllowed()) {?>
															<div>
																<span><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'PublicId'), $_smarty_tpl);?>
</span>
																<span class="fw-bold"><?php echo $_smarty_tpl->getValue('schedule')->GetPublicId();?>
</span>
															</div>
														<?php }?>

													</div>

													<div class="layout col-12 col-sm-6">
														

														<div>
															<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ScheduleLayout','args'=>$_smarty_tpl->getValue('schedule')->GetTimezone()), $_smarty_tpl);?>

														</div>

														<?php if ($_smarty_tpl->getValue('Layouts')[$_smarty_tpl->getValue('id')]->UsesDailyLayouts()) {?>
															<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'LayoutVariesByDay'), $_smarty_tpl);?>
 -
															<div class="allDailyLayouts">
																<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, DayOfWeek::Days(), 'day');
$foreach3DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('day')->value) {
$foreach3DoElse = false;
?>
																	<?php echo $_smarty_tpl->getValue('DayNames')[$_smarty_tpl->getValue('day')];?>

																	<div class="reservableSlots" id="reservableSlots_<?php echo $_smarty_tpl->getValue('day');?>
"
																		ref="reservableEdit_<?php echo $_smarty_tpl->getValue('day');?>
">
																		<?php $_smarty_tpl->getSmarty()->getRuntime('TplFunction')->callTemplateFunction($_smarty_tpl, 'display_periods', array('showReservable'=>true,'day'=>$_smarty_tpl->getValue('day')), true);?>

																	</div>
																	<div class="blockedSlots" id="blockedSlots_<?php echo $_smarty_tpl->getValue('day');?>
"
																		ref="blockedEdit_<?php echo $_smarty_tpl->getValue('day');?>
">
																		<?php $_smarty_tpl->getSmarty()->getRuntime('TplFunction')->callTemplateFunction($_smarty_tpl, 'display_periods', array('showReservable'=>false,'day'=>$_smarty_tpl->getValue('day')), true);?>

																	</div>
																<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
															</div>
															<div class="mt-4 fw-bold">
																<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ThisScheduleUsesAStandardLayout'), $_smarty_tpl);?>

															</div>
														<?php } elseif ($_smarty_tpl->getValue('Layouts')[$_smarty_tpl->getValue('id')]->UsesCustomLayout()) {?>
															<div class="mt-4 fw-bold">
																<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ThisScheduleUsesACustomLayout'), $_smarty_tpl);?>

															</div>
														<?php } else { ?>
															<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ReservableTimeSlots'), $_smarty_tpl);?>

															<div class="reservableSlots" id="reservableSlots"
																ref="reservableEdit">
																<?php $_smarty_tpl->getSmarty()->getRuntime('TplFunction')->callTemplateFunction($_smarty_tpl, 'display_periods', array('showReservable'=>true,'day'=>null), true);?>

															</div>
															<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'BlockedTimeSlots'), $_smarty_tpl);?>

															<div class="blockedSlots" id="blockedSlots" ref="blockedEdit">
																<?php $_smarty_tpl->getSmarty()->getRuntime('TplFunction')->callTemplateFunction($_smarty_tpl, 'display_periods', array('showReservable'=>false,'day'=>null), true);?>

															</div>
															<div class="mt-4 fw-bold">
																<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ThisScheduleUsesAStandardLayout'), $_smarty_tpl);?>

															</div>
														<?php }?>
													</div>
													<div class="actions col-12">
														<?php if ($_smarty_tpl->getValue('schedule')->GetIsDefault()) {?>
															<span
																class="fst-italic fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ThisIsTheDefaultSchedule'), $_smarty_tpl);?>
</span>
														<?php }?>
														<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('indicator')->handle(array('id'=>"action-indicator"), $_smarty_tpl);?>

														<div class="clear"></div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</td>
							</tr>
						<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
					</tbody>
				</table>
			</div>
		</div>
	</div>


	<?php $_smarty_tpl->renderSubTemplate("file:javascript-includes.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array('DataTable'=>true), (int) 0, $_smarty_current_dir);
?>
	<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('datatablefilter')->handle(array('tableId'=>$_smarty_tpl->getValue('tableIdFilter')), $_smarty_tpl);?>

</div>

<?php $_smarty_tpl->renderSubTemplate('file:globalfooter.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
/* smarty_template_function_display_periods_793812512691b67ab837405_33272781 */
if (!function_exists('smarty_template_function_display_periods_793812512691b67ab837405_33272781')) {
function smarty_template_function_display_periods_793812512691b67ab837405_33272781(\Smarty\Template $_smarty_tpl,$params) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Admin\\Schedules';
$params = array_merge(array('name'=>"display_periods"), $params);
foreach ($params as $key => $value) {
$_smarty_tpl->assign($key, $value);
}
?>

															<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Layouts')[$_smarty_tpl->getValue('id')]->GetSlots($_smarty_tpl->getValue('day')), 'period', false, NULL, 'layouts', array (
  'last' => true,
  'iteration' => true,
  'total' => true,
));
$foreach2DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('period')->value) {
$foreach2DoElse = false;
$_smarty_tpl->tpl_vars['__smarty_foreach_layouts']->value['iteration']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_layouts']->value['last'] = $_smarty_tpl->tpl_vars['__smarty_foreach_layouts']->value['iteration'] === $_smarty_tpl->tpl_vars['__smarty_foreach_layouts']->value['total'];
?>
																<?php if ($_smarty_tpl->getValue('period')->IsReservable() == $_smarty_tpl->getValue('showReservable')) {?>
																	<?php echo $_smarty_tpl->getValue('period')->Start->Format("H:i");?>
 - <?php echo $_smarty_tpl->getValue('period')->End->Format("H:i");?>

																	<?php if ($_smarty_tpl->getValue('period')->IsLabelled()) {?>
																		<?php echo $_smarty_tpl->getValue('period')->Label;?>

																	<?php }?>
																	<?php if (!($_smarty_tpl->getValue('__smarty_foreach_layouts')['last'] ?? null)) {?>, <?php }?>
																<?php }?>
															<?php
}
if ($foreach2DoElse) {
?>
																<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'None'), $_smarty_tpl);?>

															<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
														<?php
}}
/*/ smarty_template_function_display_periods_793812512691b67ab837405_33272781 */
}

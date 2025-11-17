<?php
/* Smarty version 5.6.0, created on 2025-11-17 16:00:04
  from 'file:Controls/RecurrenceDiv.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b3874771d00_58614804',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'ea9667823881b2c443ffebb8597ed5dbaf398621' => 
    array (
      0 => 'Controls/RecurrenceDiv.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691b3874771d00_58614804 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Controls';
?><div id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatDiv" class="repeat-div">
	<div class="form-group">
		<div class="d-flex align-items-center mb-2">
			<label class="fw-bold"
				for="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatOptions"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"RepeatPrompt"), $_smarty_tpl);?>
</label>
			<select id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatOptions" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'repeat_options'), $_smarty_tpl);?>

				class="form-select form-select-sm repeat-drop w-auto">
				<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('RepeatOptions'), 'v', false, 'k');
$foreach11DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('k')->value => $_smarty_tpl->getVariable('v')->value) {
$foreach11DoElse = false;
?>
					<option value="<?php echo $_smarty_tpl->getValue('k');?>
"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>$_smarty_tpl->getValue('v')['key']), $_smarty_tpl);?>
</option>
				<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
			</select>
		</div>

		<div class="d-flex align-items-center flex-wrap mb-2">
			<div id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatEveryDiv"
				class="recur-toggle d-none days weeks months years d-flex align-items-center flex-wrap">
				<label class="fw-bold"
					for="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatInterval"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"RepeatEveryPrompt"), $_smarty_tpl);?>
</label>
				<div class="input-group-sm d-flex align-items-center flex-wrap gap-1">
					<select id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatInterval" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'repeat_every'), $_smarty_tpl);?>

						class="form-select repeat-interval-drop w-auto">
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('html_options')->handle(array('values'=>$_smarty_tpl->getValue('RepeatEveryOptions'),'output'=>$_smarty_tpl->getValue('RepeatEveryOptions')), $_smarty_tpl);?>

					</select>
					<span class="days"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>$_smarty_tpl->getValue('RepeatOptions')['daily']['everyKey']), $_smarty_tpl);?>
</span>
					<span class="weeks"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>$_smarty_tpl->getValue('RepeatOptions')['weekly']['everyKey']), $_smarty_tpl);?>
</span>
					<span class="months"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>$_smarty_tpl->getValue('RepeatOptions')['monthly']['everyKey']), $_smarty_tpl);?>
</span>
					<span class="years"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>$_smarty_tpl->getValue('RepeatOptions')['yearly']['everyKey']), $_smarty_tpl);?>
</span>
				</div>
			</div>

			<div id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatOnWeeklyDiv" class="recur-toggle weeks d-none ms-2">
				<div class="btn-group-sm" data-bs-toggle="buttons">
					<input type="checkbox" class="btn-check" id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatDay0"
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'repeat_sunday'), $_smarty_tpl);?>
 />
					<label class="btn btn-outline-primary" for="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatDay0">
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"DaySundayAbbr"), $_smarty_tpl);?>

					</label>

					<input type="checkbox" class="btn-check" id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatDay1"
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'repeat_monday'), $_smarty_tpl);?>
 />
					<label class="btn btn-outline-primary" for="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatDay1">
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"DayMondayAbbr"), $_smarty_tpl);?>

					</label>

					<input type="checkbox" class="btn-check" id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatDay2"
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'repeat_tuesday'), $_smarty_tpl);?>
 />
					<label class="btn btn-outline-primary" for="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatDay2">
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"DayTuesdayAbbr"), $_smarty_tpl);?>

					</label>

					<input type="checkbox" class="btn-check" id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatDay3"
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'repeat_wednesday'), $_smarty_tpl);?>
 />
					<label class="btn btn-outline-primary" for="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatDay3">
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"DayWednesdayAbbr"), $_smarty_tpl);?>

					</label>

					<input type="checkbox" class="btn-check" id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatDay4"
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'repeat_thursday'), $_smarty_tpl);?>
 />
					<label class="btn btn-outline-primary" for="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatDay4">
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"DayThursdayAbbr"), $_smarty_tpl);?>

					</label>

					<input type="checkbox" class="btn-check" id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatDay5"
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'repeat_friday'), $_smarty_tpl);?>
 />
					<label class="btn btn-outline-primary" for="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatDay5">
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"DayFridayAbbr"), $_smarty_tpl);?>

					</label>

					<input type="checkbox" class="btn-check" id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatDay6"
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'repeat_saturday'), $_smarty_tpl);?>
 />
					<label class="btn btn-outline-primary" for="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatDay6">
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"DaySaturdayAbbr"), $_smarty_tpl);?>

					</label>
				</div>
			</div>

			<div id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatOnMonthlyDiv" class="recur-toggle months d-none ms-2">
				<div class="btn-group-sm" data-bs-toggle="buttons">
					<input type="radio" class="btn-check" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'REPEAT_MONTHLY_TYPE'), $_smarty_tpl);?>

						value="<?php echo RepeatMonthlyType::DayOfMonth;?>
" id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatMonthDay"
						checked />
					<label class="btn btn-outline-primary" for="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatMonthDay">
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"repeatDayOfMonth"), $_smarty_tpl);?>

					</label>

					<input type="radio" class="btn-check" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'REPEAT_MONTHLY_TYPE'), $_smarty_tpl);?>

						value="<?php echo RepeatMonthlyType::DayOfWeek;?>
" id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatMonthWeek" />
					<label class="btn btn-outline-primary" for="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatMonthWeek">
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"repeatDayOfWeek"), $_smarty_tpl);?>

					</label>
				</div>
			</div>
		</div>

		<div id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>repeatUntilDiv" class="d-none recur-toggle d-flex align-items-center">
			<label class="fw-bold"
				for="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>EndRepeat"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"RepeatUntilPrompt"), $_smarty_tpl);?>
</label>
			<input type="date" id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>EndRepeat"
				class="form-control form-control-sm w-auto dateinput"
				value="<?php if ((true && ($_smarty_tpl->hasVariable('RepeatTerminationDate') && null !== ($_smarty_tpl->getValue('RepeatTerminationDate') ?? null)))) {
echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('RepeatTerminationDate'),'format'=>'Y-m-d'), $_smarty_tpl);
}?>" />
			<input type="hidden" id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>formattedEndRepeat" <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'end_repeat_date'), $_smarty_tpl);?>

				value="<?php if ((true && ($_smarty_tpl->hasVariable('RepeatTerminationDate') && null !== ($_smarty_tpl->getValue('RepeatTerminationDate') ?? null)))) {
echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('RepeatTerminationDate'),'key'=>'system'), $_smarty_tpl);
}?>" />
		</div>

		<div id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>customDatesDiv" class="d-none specific-dates">
			<div class="d-flex align-items-center flex-wrap mb-2">
				<label class="fw-bold"
					for="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>RepeatDate"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'RepeatOn'), $_smarty_tpl);?>
</label>
				<div class="input-group input-group-sm w-auto">
					<input type="date" id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>RepeatDate" class="form-control dateinput"
						value="" />
					<input type="hidden" id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>formattedRepeatDate" key="system" />
					<button class="btn btn-primary" role="button"
						id="<?php if ((true && ($_smarty_tpl->hasVariable('prefix') && null !== ($_smarty_tpl->getValue('prefix') ?? null)))) {
echo $_smarty_tpl->getValue('prefix');
}?>AddDate"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AddDate'), $_smarty_tpl);?>
 <i
							class="bi bi-plus-square-fill"></i></button>
				</div>
			</div>
			<div class="repeat-date-list rounded border bg-white my-2 p-2">

			</div>
		</div>
	</div>
</div><?php }
}

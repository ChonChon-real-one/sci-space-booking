<?php
/* Smarty version 5.6.0, created on 2025-11-17 16:00:05
  from 'file:Reservation/pdf.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b38759fca72_71560382',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'bc43b37b13f0be35706779b1ffa32c213d82799c' => 
    array (
      0 => 'Reservation/pdf.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691b38759fca72_71560382 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Reservation';
?>var allAttributes;

function GetSelectedResourceIds() {
	var resourceIds = [parseInt($('#primaryResourceId').val())];
	$('#additionalResources').find('.resourceId').each(function (i, element) {
		resourceIds.push(parseInt($(element).val()));
	});
	return resourceIds;
}
	
function LoadCustomAttributesData() {
	var url = 'ajax/reservation_attributes_print.php?uid=' + $('#userId').val() + '&rn=' + $('#referenceNumber').val() + '&ro=' + $('#reservation-box').hasClass('readonly');

	var resourceIds = GetSelectedResourceIds();
	_.each(resourceIds, function (n) {
		url += '&rid[]=' + n;
	});
	var json = null;
	$.ajax({
        global: false,
        url: url,
        dataType: 'json',
	    success: function (data) {
            allAttributes = data;
        }
    });
};

LoadCustomAttributesData();

$('.btnPDF').click(function (e) {
	e.preventDefault();

	window.jsPDF = window.jspdf.jsPDF;

	var pdfDocument = new jsPDF();

	var logo = new Image();
	logo.src = '<?php echo $_smarty_tpl->getValue('ScriptUrl');?>
/img/<?php echo $_smarty_tpl->getValue('LogoUrl');?>
';

	pdfDocument.autoTable({
	  columnStyles: { title: { halign: 'center'  , valign: 'center', fontSize: 14}},
	  theme: 'plain',
	  body: [
		{ logo: '', title: '- <?php echo strtr((string)$_smarty_tpl->getValue('AppTitle'), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
 - '},
		{ blank: ''},
	  ],
	  didDrawCell: data => {
		if (data.section == 'body' && data.column.index == 0 && data.row.index == 0){
			pdfDocument.addImage(logo, data.cell.x, data.cell.y + 1, 0, 17);
		}
	  }
	});

	pdfDocument.autoTable({
	  styles: { halign: 'center'  , valign: 'center', fontSize: 12},
	  theme: 'plain',
	  body: [
		['<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>$_smarty_tpl->getSmarty()->getModifierCallback('capitalize')('ReservationDetails')), $_smarty_tpl);?>
'],
	  ],
	});

	pdfDocument.autoTable({
	  styles: { lineWidth: 0.02},
	  columnStyles: { reftitle: { fontStyle: 'bold'}},
	  theme: 'plain',
		body: [
		{ reftitle: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ReferenceNumber'), $_smarty_tpl);?>
', refnumb: '<?php echo $_smarty_tpl->getValue('ReferenceNumber');?>
'},
	  ],
	});

	<?php if ($_smarty_tpl->getValue('ShowUserDetails') && $_smarty_tpl->getValue('ShowReservationDetails')) {?>
		pdfDocument.autoTable({
		  styles: { lineWidth: 0.02},
		  theme: 'plain',
		  body: [
			{ user: '<?php echo strtr((string)htmlspecialchars_decode($_smarty_tpl->getValue('ReservationUserName'), ENT_QUOTES), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
'},
		  ],
		  columns: [
			{ header: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'User'), $_smarty_tpl);?>
', dataKey: 'user' },
		  ],
		});
	<?php }?>

	var durationText = document.getElementsByClassName('durationText').item(0).innerText;
	var daysText = "<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'days'), $_smarty_tpl);?>
";
	daysText = daysText.charAt(0).toUpperCase() + daysText.slice(1);

	pdfDocument.autoTable({
	  styles: { lineWidth: 0.02},
	  theme: 'plain',
		body: [
		[{ content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'BeginDate'), $_smarty_tpl);?>
', styles: { fontStyle: 'bold'}},
		 { content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('StartDate'),'key'=>'embedded_datetime'), $_smarty_tpl);?>
'},
		 { content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'EndDate'), $_smarty_tpl);?>
', styles: { fontStyle: 'bold'}},
		 { content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('EndDate'),'key'=>'embedded_datetime'), $_smarty_tpl);?>
'},
		],
		[{ content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ReservationLength'), $_smarty_tpl);?>
', styles: { fontStyle: 'bold'}},
		 { colSpan: 3, content: durationText},	 
		],
		[{ content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'RepeatPrompt'), $_smarty_tpl);?>
', styles: { fontStyle: 'bold'}},
		<?php if ($_smarty_tpl->getValue('IsRecurring')) {?>
		 { content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>$_smarty_tpl->getValue('RepeatOptions')[$_smarty_tpl->getValue('RepeatType')]['key']), $_smarty_tpl);?>
'},
		 { content: '<?php echo $_smarty_tpl->getValue('RepeatInterval');?>
'},	
		 { content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>$_smarty_tpl->getValue('RepeatOptions')[$_smarty_tpl->getValue('RepeatType')]['everyKey']), $_smarty_tpl);?>
'},
		<?php } else { ?>
		 { colSpan: 3, content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>$_smarty_tpl->getValue('RepeatOptions')[$_smarty_tpl->getValue('RepeatType')]['key']), $_smarty_tpl);?>
'},
		<?php }?>
		],
		<?php if ($_smarty_tpl->getValue('IsRecurring')) {?>
			<?php if ($_smarty_tpl->getValue('RepeatMonthlyType') != '') {?>
				[{ content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Type'), $_smarty_tpl);?>
', styles: { fontStyle: 'bold'}},
				<?php if ($_smarty_tpl->getValue('RepeatMonthlyType') == 'dayOfMonth') {?>
					{ colSpan: 3, content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'repeatDayOfMonth'), $_smarty_tpl);?>
'},
				<?php } else { ?>
					{ colSpan: 3, content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'repeatDayOfWeek'), $_smarty_tpl);?>
'},
				<?php }?>
				],
			<?php }?>
			<?php if ((is_array($_smarty_tpl->getValue('RepeatWeekdays')) && $_smarty_tpl->getSmarty()->getModifierCallback('count')($_smarty_tpl->getValue('RepeatWeekdays')) > 0)) {?>
				[{ content: daysText, styles: { fontStyle: 'bold'}},
				{ colSpan: 3, content: '<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('RepeatWeekdays'), 'day', false, NULL, 'weekdaysLoop', array (
  'last' => true,
  'iteration' => true,
  'total' => true,
));
$foreach12DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('day')->value) {
$foreach12DoElse = false;
$_smarty_tpl->tpl_vars['__smarty_foreach_weekdaysLoop']->value['iteration']++;
$_smarty_tpl->tpl_vars['__smarty_foreach_weekdaysLoop']->value['last'] = $_smarty_tpl->tpl_vars['__smarty_foreach_weekdaysLoop']->value['iteration'] === $_smarty_tpl->tpl_vars['__smarty_foreach_weekdaysLoop']->value['total'];
if (($_smarty_tpl->getValue('__smarty_foreach_weekdaysLoop')['last'] ?? null)) {
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>$_smarty_tpl->getValue('DayNames')[$_smarty_tpl->getValue('day')]), $_smarty_tpl);
} else {
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>$_smarty_tpl->getValue('DayNames')[$_smarty_tpl->getValue('day')]), $_smarty_tpl);?>
,<?php }?> <?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>'},
				],
			<?php }?>	
			[{ content: '<?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'RepeatUntilPrompt'), $_smarty_tpl);
$_prefixVariable1 = ob_get_clean();
echo strtr((string)$_prefixVariable1, array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
', styles: { fontStyle: 'bold'}},
			 { colSpan: 3, content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formatdate')->handle(array('date'=>$_smarty_tpl->getValue('RepeatTerminationDate')), $_smarty_tpl);?>
'},	 
			],
		<?php }?>
		],
	});

	pdfDocument.autoTable({
	  styles: { lineWidth: 0.02},
	  columnStyles: { 1: { cellWidth: 16}, 2: { cellWidth: 18},3: { cellWidth: 20}},
	  theme: 'plain',
		body: [
		[{ content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Resources"), $_smarty_tpl);?>
', styles: { fontStyle: 'bold'}},
		 { content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"RequiresApproval"), $_smarty_tpl);?>
', styles: { fontStyle: 'bold', fontSize: 7, halign: 'center'}},
		 { content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"RequiresCheckInNotification"), $_smarty_tpl);?>
', styles: { fontStyle: 'bold', fontSize: 7, halign: 'center'}},
		 { content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ReleasedIn"), $_smarty_tpl);?>
 (<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"minutes"), $_smarty_tpl);?>
)', styles: { fontStyle: 'bold', fontSize: 7, halign: 'center'}},
		],
		[{ content: '<?php echo strtr((string)$_smarty_tpl->getValue('Resource')->Name, array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
'},
		 { content: '<?php if ($_smarty_tpl->getValue('Resource')->GetRequiresApproval()) {?>X<?php }?>', styles: { halign: 'center'}},
		 { content: '<?php if ($_smarty_tpl->getValue('Resource')->IsCheckInEnabled()) {?>X<?php }?>', styles: { halign: 'center'}},
		 { content: '<?php if ($_smarty_tpl->getValue('Resource')->IsAutoReleased()) {
echo $_smarty_tpl->getValue('Resource')->GetAutoReleaseMinutes();
}?>', styles: { halign: 'center'}},
		],
		<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('AvailableResources'), 'resource');
$foreach13DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('resource')->value) {
$foreach13DoElse = false;
?>
			<?php if (is_array($_smarty_tpl->getValue('AdditionalResourceIds')) && $_smarty_tpl->getSmarty()->getModifierCallback('in_array')($_smarty_tpl->getValue('resource')->Id,$_smarty_tpl->getValue('AdditionalResourceIds'))) {?>
				[{ content: '<?php echo strtr((string)$_smarty_tpl->getValue('resource')->Name, array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
'},
				 { content: '<?php if ($_smarty_tpl->getValue('resource')->GetRequiresApproval()) {?>X<?php }?>', styles: { fontStyle: 'bold', halign: 'center'}},
				 { content: '<?php if ($_smarty_tpl->getValue('resource')->IsCheckInEnabled()) {?>X<?php }?>', styles: { fontStyle: 'bold', halign: 'center'}},
				 { content: '<?php if ($_smarty_tpl->getValue('resource')->IsAutoReleased()) {
echo $_smarty_tpl->getValue('resource')->GetAutoReleaseMinutes();
} else { ?> - <?php }?>', styles: { halign: 'center'}},
				],
			<?php }?>
		<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
		],
	});

	<?php if ($_smarty_tpl->getValue('ShowReservationDetails') && is_array($_smarty_tpl->getValue('Accessories')) && $_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('Accessories') ?? null)===null||$tmp==='' ? array() ?? null : $tmp)) > 0) {?>
	pdfDocument.autoTable({
	  styles: { lineWidth: 0.02},
	  columnStyles: { 1: { cellWidth: 18}},
	  theme: 'plain',
		body: [
		[{ content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Accessories"), $_smarty_tpl);?>
', styles: { fontStyle: 'bold'}},
		 { content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Quantity"), $_smarty_tpl);?>
', styles: { fontStyle: 'bold', fontSize: 7, halign: 'center'}},
		],
		<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Accessories'), 'accessory');
$foreach14DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('accessory')->value) {
$foreach14DoElse = false;
?>
			[{ content: '<?php echo strtr((string)$_smarty_tpl->getValue('accessory')->Name, array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
'},
			 { content: '<?php echo $_smarty_tpl->getValue('accessory')->QuantityReserved;?>
', styles: { halign: 'center'}},
			],
		<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
		]
	});
	<?php }?>

	<?php if ($_smarty_tpl->getValue('ShowReservationDetails') && $_smarty_tpl->getValue('ShowParticipation') && $_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('Participants') ?? null)===null||$tmp==='' ? array() ?? null : $tmp)) > 0) {?>
	pdfDocument.autoTable({
	  styles: { lineWidth: 0.02},
	  columnStyles: { 1: { cellWidth: 80}},
	  theme: 'plain',
		body: [
		[{ content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Participants"), $_smarty_tpl);?>
', styles: { fontStyle: 'bold'}},
		 { content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Email"), $_smarty_tpl);?>
', styles: { fontStyle: 'bold', fontSize: 7}},
		],
		<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Participants'), 'user');
$foreach15DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('user')->value) {
$foreach15DoElse = false;
?>
			[{ content: '<?php echo strtr((string)htmlspecialchars_decode($_smarty_tpl->getValue('user')->FullName, ENT_QUOTES), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
'},
			 { content: '<?php echo $_smarty_tpl->getValue('user')->Email;?>
'},
			],
		<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
		]
	});
	<?php }?>

	<?php if ($_smarty_tpl->getValue('ShowReservationDetails') && $_smarty_tpl->getValue('ShowParticipation') && $_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('Invitees') ?? null)===null||$tmp==='' ? array() ?? null : $tmp)) > 0) {?>
	pdfDocument.autoTable({
	  styles: { lineWidth: 0.02},
	  columnStyles: { 1: { cellWidth: 80}},
	  theme: 'plain',
		body: [
		[{ content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"InvitationList"), $_smarty_tpl);?>
', styles: { fontStyle: 'bold'}},
		 { content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"Email"), $_smarty_tpl);?>
', styles: { fontStyle: 'bold', fontSize: 7}},
		],
		<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Invitees'), 'user');
$foreach16DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('user')->value) {
$foreach16DoElse = false;
?>
			[{ content: '<?php echo strtr((string)htmlspecialchars_decode($_smarty_tpl->getValue('user')->FullName, ENT_QUOTES), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
'},
			 { content: '<?php echo $_smarty_tpl->getValue('user')->Email;?>
'},
			],
		<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
		]
	});
	<?php }?>

	pdfDocument.autoTable({
	  styles: { lineWidth: 0.02},
	  columnStyles: { 1: { cellWidth: 80}},
	  theme: 'plain',
		body: [
		[{ content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ReservationTitle"), $_smarty_tpl);?>
', styles: { fontStyle: 'bold'}},
		],
		[{ content: '<?php echo strtr((string)htmlspecialchars_decode($_smarty_tpl->getValue('ReservationTitle'), ENT_QUOTES), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
'},
		],
		[{ content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ReservationDescription"), $_smarty_tpl);?>
', styles: { fontStyle: 'bold'}},
		],
		[{ content: '<?php echo strtr((string)htmlspecialchars_decode($_smarty_tpl->getValue('Description'), ENT_QUOTES), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
'},
		],
		]
	});

	var bodyAttributes = [[{ content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"AdditionalAttributes"), $_smarty_tpl);?>
', styles: { fontStyle: 'bold'}}, { content: ''}]];

	if (allAttributes && Object.keys(allAttributes).length != 0) {
		for (var obj in allAttributes) {
			if (allAttributes[obj][0] == "4") {
				if (allAttributes[obj][2] == "1") {
					bodyAttributes.push([{ content: allAttributes[obj][1], styles: { fontStyle: 'bold'}}, { content: 'X', styles: { fontStyle: 'bold', halign: 'center'}}]);
				};
			} else {
				bodyAttributes.push([{ colSpan: 2, content: allAttributes[obj][1], styles: { fontStyle: 'bold'}}]);
				bodyAttributes.push([{ colSpan: 2, content: allAttributes[obj][2]}]);
			};
		};
		pdfDocument.autoTable({
			styles: { lineWidth: 0.02},
			columnStyles: { 1: { cellWidth: 10}},
			theme: 'plain',
			body: bodyAttributes,
	});
	};

	<?php if ($_smarty_tpl->getValue('RemindersEnabled')) {?>
	pdfDocument.autoTable({
	  styles: { lineWidth: 0.02},
	  theme: 'plain',
		body: [
		[{ content: '<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"SendReminder"), $_smarty_tpl);?>
', styles: { fontStyle: 'bold'}},
		<?php if ($_smarty_tpl->getValue('ReminderTimeStart') != '') {?>
		<?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ReminderBeforeStart'), $_smarty_tpl);
$_prefixVariable2=ob_get_clean();
$_smarty_tpl->assign('ReminderBeforeStart', $_prefixVariable2, false, NULL);?>
		{ content: '<?php echo $_smarty_tpl->getValue('ReminderTimeStart');?>
 <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>$_smarty_tpl->getValue('ReminderIntervalStart')), $_smarty_tpl);?>
 <?php echo strtr((string)$_smarty_tpl->getValue('ReminderBeforeStart'), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
'},
		<?php }?>
		<?php if ($_smarty_tpl->getValue('ReminderTimeEnd') != '') {?>
		<?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ReminderBeforeEnd'), $_smarty_tpl);
$_prefixVariable3=ob_get_clean();
$_smarty_tpl->assign('ReminderBeforeEnd', $_prefixVariable3, false, NULL);?>
		{ content: '<?php echo $_smarty_tpl->getValue('ReminderTimeEnd');?>
 <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>$_smarty_tpl->getValue('ReminderIntervalEnd')), $_smarty_tpl);?>
 <?php echo strtr((string)$_smarty_tpl->getValue('ReminderBeforeEnd'), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
'},
		<?php }?>
		],
		]
	});
	<?php }?>

	<?php if ($_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('Attachments') ?? null)===null||$tmp==='' ? array() ?? null : $tmp)) > 0) {?>
	pdfDocument.autoTable({
	  styles: { lineWidth: 0.02},
	  theme: 'plain',
		body: [
		[{ content: '<?php ob_start();
echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Attachments'), $_smarty_tpl);
$_prefixVariable4 = ob_get_clean();
echo strtr((string)$_prefixVariable4, array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
 (<?php echo $_smarty_tpl->getSmarty()->getModifierCallback('count')((($tmp = $_smarty_tpl->getValue('Attachments') ?? null)===null||$tmp==='' ? array() ?? null : $tmp));?>
)', styles: { fontStyle: 'bold'}},
		],
		<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('Attachments'), 'attachment');
$foreach17DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('attachment')->value) {
$foreach17DoElse = false;
?>
		[{ content: '<?php echo strtr((string)$_smarty_tpl->getValue('attachment')->FileName(), array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"));?>
'},
		],
		<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
		]
	});
	<?php }?>

	<?php if ($_smarty_tpl->getValue('Terms') != null&$_smarty_tpl->getValue('TermsAccepted')) {?>
	pdfDocument.autoTable({
	  styles: { lineWidth: 0.02},
	  columnStyles: { 1: { cellWidth: 10}},
	  theme: 'plain',
		body: [
		[{ content: "<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>strtr((string)'IAccept', array("\\" => "\\\\", "'" => "\\'", "\"" => "\\\"", "\r" => "\\r", 
						"\n" => "\\n", "</" => "<\/", "<!--" => "<\!--", "<s" => "<\s", "<S" => "<\S",
						"`" => "\\`", "\${" => "\\\$\{"))), $_smarty_tpl);?>
 <?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'TheTermsOfService'), $_smarty_tpl);?>
", styles: { fontStyle: 'bold'}},
		 { content: 'X', styles: { fontStyle: 'bold', halign: 'center'}},
		],
		]
	});
	<?php }?>
	window.open(URL.createObjectURL(pdfDocument.output("blob")))
});
<?php }
}

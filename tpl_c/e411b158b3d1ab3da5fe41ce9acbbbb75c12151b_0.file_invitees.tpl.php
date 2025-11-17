<?php
/* Smarty version 5.6.0, created on 2025-11-17 16:00:05
  from 'file:Reservation/invitees.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b38753c7a12_36853118',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    'e411b158b3d1ab3da5fe41ce9acbbbb75c12151b' => 
    array (
      0 => 'Reservation/invitees.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691b38753c7a12_36853118 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Reservation';
?><div id="reservationParticipation">

	<div class="d-flex align-items-center gap-1 mb-2">
		<label class="fw-bold mb-0" for="inviteeAutocomplete"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"InvitationList"), $_smarty_tpl);?>
<span
				class="badge bg-secondary ms-1" id="inviteeBadge">0</span></label>

	</div>
	<div class="d-flex align-items-center flex-wrap gap-1">
		<div class="participationText d-flex align-items-center flex-wrap gap-1">
			<span class="fw-bold d-none d-sm-inline-block"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Add'), $_smarty_tpl);?>
</span>
			<input type="search" id="inviteeAutocomplete" class="form-control form-control-sm w-auto user-search"
				placeholder="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'NameOrEmail'), $_smarty_tpl);?>
" />
			<span class="d-none d-sm-inline-block vr m-2"></span>
		</div>
		<div class="participationButtons d-flex align-items-center flex-wrap gap-1">
			<a href="#" id="promptForInvitees" class="link-primary me-2">
				<i class="bi bi-person-fill me-1"></i><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Users'), $_smarty_tpl);?>

			</a>
			<a id="promptForGroupInvitees" type="button" class="link-primary me-2">
				<i class="bi bi-people-fill me-1"></i><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Groups'), $_smarty_tpl);?>

			</a>
			<?php if ($_smarty_tpl->getValue('AllowGuestParticipation')) {?>
				<a href="#" id="promptForGuests" class="link-primary">
					<i class="bi bi-person-plus-fill me-1"></i><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Guest'), $_smarty_tpl);?>

				</a>
			<?php }?>
			<div id="allowParticipation" class="ms-1">
				<div class="form-check">
					<input class="form-check-input" type="checkbox" <?php if ($_smarty_tpl->getValue('AllowParticipantsToJoin')) {?>checked="checked" <?php }?>
						<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('formname')->handle(array('key'=>'ALLOW_PARTICIPATION'), $_smarty_tpl);?>
 id="allowParticipationCheckbox">
					<label class="form-check-label"
						for="allowParticipationCheckbox"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AllowParticipantsToJoin'), $_smarty_tpl);?>
</label>
				</div>
			</div>
		</div>
	</div>

	<div id="inviteeList" class="rounded border bg-white my-2 p-2">
	</div>



	<div class="modal fade" id="inviteeDialog" tabindex="-1" role="dialog" aria-labelledby="inviteeModalLabel"
		aria-hidden="true">
		<div class="modal-dialog modal-dialog-scrollable">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="inviteeModalLabel"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'InviteOthers'), $_smarty_tpl);?>
</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
				</div>
				<div class="modal-body">
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary"
						data-bs-dismiss="modal"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Done'), $_smarty_tpl);?>
</button>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="inviteeGuestDialog" tabindex="-1" role="dialog" aria-labelledby="inviteeGuestModalLabel"
		aria-hidden="true">
		<div class="modal-dialog">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="inviteeGuestModalLabel"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'InviteOthers'), $_smarty_tpl);?>
</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
				</div>
				<div class="modal-body">
					<div class="form-group row">
						<label for="txtGuestEmail"
							class="col-2 form-control-label fw-bold align-items-center mb-0"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Email'), $_smarty_tpl);?>
</label>
						<div class="col-8">
							<input id="txtGuestEmail" type="email" class="form-control form-control-sm" />
						</div>
						<div class="col-2">
							<button id="btnAddGuest" class="btn btn-link link-primary" type="button"><span
									class="visually-hidden"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Guest'), $_smarty_tpl);?>
</span><i
									class="bi bi-person-plus-fill icon add"></i></button>
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary"
						data-bs-dismiss="modal"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Done'), $_smarty_tpl);?>
</button>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="inviteeGroupDialog" tabindex="-1" role="dialog" aria-labelledby="inviteeGroupModalLabel"
		aria-hidden="true">
		<div class="modal-dialog modal-dialog-scrollable">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="inviteeGroupModalLabel"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'InviteOthers'), $_smarty_tpl);?>
</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-hidden="true"></button>
				</div>
				<div class="modal-body">
				</div>
				<div class="modal-footer">
					<button type="button" class="btn btn-primary"
						data-bs-dismiss="modal"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Done'), $_smarty_tpl);?>
</button>
				</div>
			</div>
		</div>
	</div>

</div><?php }
}

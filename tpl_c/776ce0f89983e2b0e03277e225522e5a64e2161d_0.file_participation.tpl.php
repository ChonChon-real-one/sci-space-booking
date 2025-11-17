<?php
/* Smarty version 5.6.0, created on 2025-11-17 16:00:04
  from 'file:Reservation/participation.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691b387454e5d9_69779595',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '776ce0f89983e2b0e03277e225522e5a64e2161d' => 
    array (
      0 => 'Reservation/participation.tpl',
      1 => 1763233132,
      2 => 'file',
    ),
  ),
  'includes' => 
  array (
  ),
))) {
function content_691b387454e5d9_69779595 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Reservation';
?><div id="reservationParticipation">
	<div class="d-flex align-items-center gap-1 mb-2">
		<label class="fw-bold mb-0" for="participantAutocomplete"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>"ParticipantList"), $_smarty_tpl);?>
<span
				class="badge bg-secondary ms-1" id="participantBadge">0</span></label>
	</div>

	<div class="d-flex flex-wrap gap-1">
		<div class="participationText d-flex align-items-center flex-wrap gap-1">
			<span class="fw-bold d-none d-sm-inline-block"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Add'), $_smarty_tpl);?>
</span>
			<input type="search" id="participantAutocomplete" class="form-control form-control-sm w-auto user-search"
				placeholder="<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'NameOrEmail'), $_smarty_tpl);?>
" />
			<span class="d-none d-sm-inline-block vr m-2"></span>
		</div>
		<div class="participationButtons d-flex align-items-center flex-wrap gap-1">
			<a href="#" id="promptForParticipants" class="link-primary me-2">
				<i class="bi bi-person-fill"></i>
				<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Users'), $_smarty_tpl);?>

			</a>
			<a href="#" id="promptForGroupParticipants" class="link-primary">
				<i class="bi bi-people-fill"></i>
				<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Groups'), $_smarty_tpl);?>

			</a>
		</div>
	</div>

	<div id="participantList" class="rounded border bg-white my-2 p-2">
	</div>


	<div class="modal fade" id="participantDialog" tabindex="-1" role="dialog" aria-labelledby="participantModalLabel"
		aria-hidden="true">
		<div class="modal-dialog modal-dialog-scrollable">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="participantModalLabel"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AddParticipants'), $_smarty_tpl);?>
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

	<div class="modal fade" id="participantGroupDialog" tabindex="-1" role="dialog"
		aria-labelledby="participantGroupModalLabel" aria-hidden="true">
		<div class="modal-dialog modal-dialog-scrollable">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="participantGroupModalLabel"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'AddParticipants'), $_smarty_tpl);?>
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

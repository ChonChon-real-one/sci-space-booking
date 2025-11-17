<?php
/* Smarty version 5.6.0, created on 2025-11-17 10:28:32
  from 'file:Install/install.tpl' */

/* @var \Smarty\Template $_smarty_tpl */
if ($_smarty_tpl->getCompiled()->isFresh($_smarty_tpl, array (
  'version' => '5.6.0',
  'unifunc' => 'content_691aeac02d6c10_54973291',
  'has_nocache_code' => false,
  'file_dependency' => 
  array (
    '307c0fba55c89a497bb6b3734742ed61fe6b1f4a' => 
    array (
      0 => 'Install/install.tpl',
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
function content_691aeac02d6c10_54973291 (\Smarty\Template $_smarty_tpl) {
$_smarty_current_dir = 'C:\\xampp\\htdocs\\app\\tpl\\Install';
$_smarty_tpl->renderSubTemplate('file:globalheader.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
?>

<div id="page-install">
	<div class="card shadow">
		<div class="card-body">
			<h1 class="border-bottom text-center mb-3"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'InstallApplication'), $_smarty_tpl);?>
</h1>

			<?php if ($_smarty_tpl->getValue('ShowScriptUrlWarning')) {?>
				<div class="alert alert-danger">
					<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ScriptUrlWarning','args'=>((string)$_smarty_tpl->getValue('CurrentScriptUrl')).",".((string)$_smarty_tpl->getValue('SuggestedScriptUrl'))), $_smarty_tpl);?>

				</div>
			<?php }?>

			<div>
				<form class="register" method="post" action="<?php echo $_SERVER['SCRIPT_NAME'];?>
" role="form">

					<?php if ($_smarty_tpl->getValue('ShowInvalidPassword')) {?>
						<div class="error alert alert-danger"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'IncorrectInstallPassword'), $_smarty_tpl);?>
</div>
					<?php }?>

					<?php if ($_smarty_tpl->getValue('InstallPasswordMissing')) {?>
						<div class='error alert alert-info'>
							<div><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'SetInstallPassword'), $_smarty_tpl);?>
</div>

							<div>
								<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'InstallPasswordInstructions','args'=>((string)$_smarty_tpl->getValue('ConfigPath')).",".((string)$_smarty_tpl->getValue('ConfigSetting')).",".((string)$_smarty_tpl->getValue('SuggestedInstallPassword'))), $_smarty_tpl);?>

							</div>
						</div>
					<?php }?>

					<?php if ($_smarty_tpl->getValue('ShowUpToDateMessage')) {?>
						<div class="error mb-3">
							<h3><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'NoUpgradeNeeded'), $_smarty_tpl);?>
</h3>
						</div>
					<?php }?>

					<?php if ($_smarty_tpl->getValue('ShowPasswordPrompt')) {?>
						<div class="form-group">
							<div><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ProvideInstallPassword'), $_smarty_tpl);?>
</div>
							<div><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'InstallPasswordLocation','args'=>((string)$_smarty_tpl->getValue('ConfigPath')).",".((string)$_smarty_tpl->getValue('ConfigSetting'))), $_smarty_tpl);?>
</div>
							<div><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('textbox')->handle(array('type'=>"password",'name'=>"INSTALL_PASSWORD",'size'=>"20"), $_smarty_tpl);?>
</div>
							<div>
								<button type="submit" name="" class="btn btn-outline-secondary mt-2"
									value="submit"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Next'), $_smarty_tpl);?>
<i
										class="bi bi-arrow-right-circle-fill ms-1"></i></button>
							</div>
						</div>
					<?php }?>

					<?php if ($_smarty_tpl->getValue('ShowDatabasePrompt')) {?>
						<div class="list-group-numbered">
							<li class="list-group-item mb-3"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'VerifyInstallSettings','args'=>$_smarty_tpl->getValue('ConfigPath')), $_smarty_tpl);?>

								<div class="ms-3">
									<div><span class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'DatabaseName'), $_smarty_tpl);?>
:</span> <?php echo $_smarty_tpl->getValue('dbname');?>
</div>
									<div><span class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'DatabaseUser'), $_smarty_tpl);?>
:</span> <?php echo $_smarty_tpl->getValue('dbuser');?>
</div>
									<div><span class="fw-bold"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'DatabaseHost'), $_smarty_tpl);?>
:</span> <?php echo $_smarty_tpl->getValue('dbhost');?>
</div>
								</div>
							</li>
							<li class="list-group-item"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'DatabaseCredentials'), $_smarty_tpl);?>

								<div class="form-group ms-3">
									<label class="fw-bold" for="dbUser"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'MySQLUser'), $_smarty_tpl);?>
</label>
									<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('textbox')->handle(array('name'=>"INSTALL_DB_USER",'size'=>"20",'id'=>'dbUser'), $_smarty_tpl);?>

								</div>
								<div class="form-group ms-3 mb-3">
									<label class="fw-bold" for="dbPassword"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Password'), $_smarty_tpl);?>
</label>
									<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('textbox')->handle(array('type'=>"password",'name'=>"INSTALL_DB_PASSWORD",'size'=>"20",'id'=>'dbPassword'), $_smarty_tpl);?>

								</div>
							</li>
							<?php if ($_smarty_tpl->getValue('ShowInstallOptions')) {?>
								<li class="list-group-item mb-3"><span
										class="fst-italic"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'InstallOptionsWarning'), $_smarty_tpl);?>
</span>
									<div class="ms-3">
										<div class="form-check">
											<input class="form-check-input" type="checkbox" id="create_database"
												name="create_database" />
											<label class="form-check-label" for="create_database"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'CreateDatabase'), $_smarty_tpl);?>

												(<?php echo $_smarty_tpl->getValue('dbname');?>
)<span
													class="text-danger fw-bold ms-1"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'DataWipeWarning'), $_smarty_tpl);?>
</span></label>
										</div>
										<div class="form-check">
											<input class="form-check-input" type="checkbox" id="create_user"
												name="create_user" />
											<label class="form-check-label" for="create_user">
												<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'CreateDatabaseUser'), $_smarty_tpl);?>

												(<?php echo $_smarty_tpl->getValue('dbuser');?>
)</label>
										</div>
										<div class="form-check">
											<input class="form-check-input" type="checkbox" id="create_sample_data"
												name="create_sample_data" />
											<label class="form-check-label" for="create_sample_data">
												<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'PopulateExampleData'), $_smarty_tpl);?>
</label>
										</div>
									</div>
								</li>
								<div>
									<button type="submit" name="run_install" class="btn btn-outline-secondary"
										value="submit"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'RunInstallation'), $_smarty_tpl);?>
<i
											class="bi bi-arrow-right-circle-fill ms-1"></i>
								</div>
							<?php }?>
							<?php if ($_smarty_tpl->getValue('ShowUpgradeOptions')) {?>
								<li class="list-group-item">
									<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'UpgradeNotice','args'=>((string)$_smarty_tpl->getValue('CurrentVersion')).",".((string)$_smarty_tpl->getValue('TargetVersion'))), $_smarty_tpl);?>

									<div class="my-3">
										<button type="submit" name="run_upgrade" class="btn btn-outline-secondary"
											value="submit"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'RunUpgrade'), $_smarty_tpl);?>
<i
												class="bi bi-arrow-right-circle-fill ms-1"></i>
									</div>
								</li>
							<?php }?>
						</div>
					<?php }?>

					<div class="no-style">
						<?php
$_from = $_smarty_tpl->getSmarty()->getRuntime('Foreach')->init($_smarty_tpl, $_smarty_tpl->getValue('installresults'), 'result');
$foreach0DoElse = true;
foreach ($_from ?? [] as $_smarty_tpl->getVariable('result')->value) {
$foreach0DoElse = false;
?>
							<div><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Executing'), $_smarty_tpl);?>
: <?php echo $_smarty_tpl->getValue('result')->taskName;?>
</div>
							<?php if ($_smarty_tpl->getValue('result')->WasSuccessful()) {?>
								<div class="alert alert-success"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Success'), $_smarty_tpl);?>
</div>
							<?php } else { ?>
								<div class="alert alert-danger">
									<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'StatementFailed'), $_smarty_tpl);?>

									<div class='no-style'>
										<div><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'SQLStatement'), $_smarty_tpl);?>

											<pre><?php echo $_smarty_tpl->getValue('result')->sqlText;?>
</pre>
										</div>
										<div><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ErrorCode'), $_smarty_tpl);?>

											<pre><?php echo $_smarty_tpl->getValue('result')->sqlErrorCode;?>
</pre>
										</div>
										<div><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'ErrorText'), $_smarty_tpl);?>

											<pre><?php echo $_smarty_tpl->getValue('result')->sqlErrorText;?>
</pre>
										</div>
									</div>
								</div>
							<?php }?>
						<?php
}
$_smarty_tpl->getSmarty()->getRuntime('Foreach')->restore($_smarty_tpl, 1);?>
						<div>&nbsp;</div>
						<div>
							<?php if ($_smarty_tpl->getValue('InstallCompletedSuccessfully')) {?>
								<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'InstallationSuccess'), $_smarty_tpl);?>

								<br />
								<a href="<?php echo $_smarty_tpl->getValue('Path');
echo Pages::REGISTRATION;?>
" class="link-primary"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Register'), $_smarty_tpl);?>
</a>
								<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'RegisterAdminUser','args'=>((string)$_smarty_tpl->getValue('ConfigPath'))), $_smarty_tpl);?>

								<br />
								<br />
								<a href="<?php echo $_smarty_tpl->getValue('Path');
echo Pages::LOGIN;?>
" class="link-primary"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'Login'), $_smarty_tpl);?>
</a>
								<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'LoginWithSampleAccounts'), $_smarty_tpl);?>

							<?php }?>
							<?php if ($_smarty_tpl->getValue('UpgradeCompletedSuccessfully')) {?>
								<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'InstalledVersion','args'=>$_smarty_tpl->getValue('TargetVersion')), $_smarty_tpl);?>

								<h3><a href="configure.php" class="link-primary"><?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'InstallUpgradeConfig'), $_smarty_tpl);?>
</a>
								</h3>
							<?php }?>
							<?php if ($_smarty_tpl->getValue('InstallFailed')) {?>
								<?php echo $_smarty_tpl->getSmarty()->getFunctionHandler('translate')->handle(array('key'=>'InstallationFailure'), $_smarty_tpl);?>

							<?php }?>
						</div>
					</div>


				</form>
			</div>
		</div>
	</div>
</div>

<?php $_smarty_tpl->renderSubTemplate("file:javascript-includes.tpl", $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
$_smarty_tpl->renderSubTemplate('file:globalfooter.tpl', $_smarty_tpl->cache_id, $_smarty_tpl->compile_id, 0, $_smarty_tpl->cache_lifetime, array(), (int) 0, $_smarty_current_dir);
}
}

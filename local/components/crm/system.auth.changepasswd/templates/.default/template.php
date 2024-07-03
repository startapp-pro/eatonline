<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<div class="bx-auth">

<?
ShowMessage($arParams["~AUTH_RESULT"]);
?>
<div class="form-page" style="padding: 50px 20px 0">
<form method="post" action="<?=$arResult["AUTH_FORM"]?>" name="bform">
	<?if (strlen($arResult["BACKURL"]) > 0): ?>
	<input type="hidden" name="backurl" value="<?=$arResult["BACKURL"]?>" />
	<? endif ?>
	<input type="hidden" name="AUTH_FORM" value="Y">
	<input type="hidden" name="TYPE" value="CHANGE_PWD">
		<h2><?=GetMessage("AUTH_CHANGE_PASSWORD")?></h2>
	<table class="data-table bx-changepass-table" style="margin: 0 auto;text-align: center;max-width: 250px;">
		
		<tbody>
			<tr>
				<td>
					<div class="input-wrapper">
						<span><em class="starrequired">*</em><?=GetMessage("AUTH_LOGIN")?></span>
						<input type="text" name="USER_LOGIN" maxlength="50" value="<?=$arResult["LAST_LOGIN"]?>" class="bx-auth-input input" />
					</div>
				</td>
			</tr>
			<tr>
				
				<td>
					<div class="input-wrapper">
						<span><em class="starrequired">*</em><?=GetMessage("AUTH_CHECKWORD")?></span>
						<input type="text" name="USER_CHECKWORD" maxlength="50" value="<?=$arResult["USER_CHECKWORD"]?>" class="bx-auth-input input" />
					</div>
				</td>
			</tr>
			<tr>
				<td>
					<div class="input-wrapper">
						<span><em class="starrequired">*</em><?=GetMessage("AUTH_NEW_PASSWORD_REQ")?></span>
						<input type="password" name="USER_PASSWORD" maxlength="50" value="<?=$arResult["USER_PASSWORD"]?>" class="bx-auth-input input" autocomplete="off" />
					</div>
				</td>
				
			</tr>
			<tr>
				<td>
					<?if($arResult["SECURE_AUTH"]):?>
					<span class="bx-auth-secure" id="bx_auth_secure" title="<?echo GetMessage("AUTH_SECURE_NOTE")?>" style="display:none">
						<div class="bx-auth-secure-icon"></div>
					</span>
					<noscript>
						<span class="bx-auth-secure" title="<?echo GetMessage("AUTH_NONSECURE_NOTE")?>">
							<div class="bx-auth-secure-icon bx-auth-secure-unlock"></div>
						</span>
					</noscript>
					<script type="text/javascript">
						document.getElementById('bx_auth_secure').style.display = 'inline-block';
					</script>
					<?endif?>
				</td>
			</tr>
			<tr>
				<td>
					<div class="input-wrapper">
						<span><em class="starrequired">*</em><?=GetMessage("AUTH_NEW_PASSWORD_CONFIRM")?></span>
						<input type="password" name="USER_CONFIRM_PASSWORD" maxlength="50" value="<?=$arResult["USER_CONFIRM_PASSWORD"]?>" class="bx-auth-input input" autocomplete="off" />
					</div>
				</td>
			</tr>
		<?if($arResult["USE_CAPTCHA"]):?>
			<tr>
				<td>
					<input type="hidden" name="captcha_sid" value="<?=$arResult["CAPTCHA_CODE"]?>" />
					<img src="/bitrix/tools/captcha.php?captcha_sid=<?=$arResult["CAPTCHA_CODE"]?>" width="180" height="40" alt="CAPTCHA" />
				</td>
			</tr>
			<tr>
				<td>
					<div class="input-wrapper">
						<span><em class="starrequired">*</em><?echo GetMessage("system_auth_captcha")?></span>
						<input type="text" class="input" name="captcha_word" maxlength="50" value="" />
					</div>
				</td>
			</tr>
		<?endif?>
		</tbody>
		<tfoot>
			<tr>
				<td style="text-align: center;"><input type="submit" class="btn-orange" name="change_pwd" value="<?=GetMessage("AUTH_CHANGE")?>" /></td>
			</tr>
		</tfoot>
	</table>

<p style="text-align: center;margin-top: 15px;"><?echo $arResult["GROUP_POLICY"]["PASSWORD_REQUIREMENTS"];?></p>
<p style="text-align: center;margin-top: 15px;"><span class="starrequired">*</span><?=GetMessage("AUTH_REQ")?></p>
<p style="text-align: center;margin-top: 15px;">
<a href="<?=$arResult["AUTH_AUTH_URL"]?>" style="color: #871919; font-weight: 600;"><b><?=GetMessage("AUTH_AUTH")?></b></a>
</p>

</form>
</div>
<script type="text/javascript">
document.bform.USER_LOGIN.focus();
</script>
</div>
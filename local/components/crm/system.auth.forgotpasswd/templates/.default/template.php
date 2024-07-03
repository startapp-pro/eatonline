<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?><?

ShowMessage($arParams["~AUTH_RESULT"]);

?>
<div class="form-page" style="padding: 50px 20px 0">
	<form name="bform" method="post" target="_top" action="<?=$arResult["AUTH_URL"]?>">
		<?
		if (strlen($arResult["BACKURL"]) > 0)
		{
			?>
			<input type="hidden" name="backurl" value="<?=$arResult["BACKURL"]?>" />
			<?
		}
		?>
		<input type="hidden" name="AUTH_FORM" value="Y">
		<input type="hidden" name="TYPE" value="SEND_PWD">
		<h2 style="max-width: 640px; margin: 0 auto 30px;">
			<?=GetMessage("AUTH_FORGOT_PASSWORD_1")?>
		</h2>

		<table class="data-table bx-forgotpass-table" style="margin: 0 auto;">
			<thead>
				<tr> 
					<td colspan="2"><b style="display: block;font-size: 14px;text-align: center;margin-bottom: 15px;"><?=GetMessage("AUTH_GET_CHECK_STRING")?></b></td>
				</tr>
			</thead>
			<tbody>
				<tr>
					<td>
						<div class="input-wrapper">
							<span><?=GetMessage("AUTH_LOGIN")?></span>
							<input type="text" class="input" name="USER_LOGIN" maxlength="50" value="<?=$arResult["LAST_LOGIN"]?>" />
							
						</div>	
					</td>
					
			</tr>
			<tr>
				<td>
					<span style="display: block;font-size: 14px;text-align: center;margin-bottom: 25px;">
						<?=GetMessage("AUTH_OR")?>
					</span>
				</td>
			</tr>
			<tr> 
				<td>
					<div class="input-wrapper">
						<span>
							<?=GetMessage("AUTH_EMAIL")?>
						</span>
						<input type="text" class="input" name="USER_EMAIL" maxlength="255" />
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
						<span>
							<?echo GetMessage("system_auth_captcha")?>
						</span>
						<input type="text" class="input" name="captcha_word" maxlength="50" value="" />
					</div>
				</td>
			</tr>
			<?endif?>
		</tbody>
		<tfoot>
			<tr> 
				<td colspan="2" style="text-align: center;">
					<input type="submit" class="btn-orange" name="send_account_info" value="<?=GetMessage("AUTH_SEND")?>" />
				</td>
			</tr>
		</tfoot>
	</table>
	<p style="text-align: center;margin-top: 25px;">
		<a href="<?=$arResult["AUTH_AUTH_URL"]?>" class="red-text" style="color: #871919; font-weight: 600;"><b><?=GetMessage("AUTH_AUTH")?></b></a>
	</p> 
</form>

</div>

<script type="text/javascript">
document.bform.USER_LOGIN.focus();
</script>

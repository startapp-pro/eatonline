<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/**
 * Bitrix vars
 * @global CMain $APPLICATION
 * @global CUser $USER
 * @var array $arParams
 * @var array $arResult
 * @param CBitrixComponentTemplate $this
 */
?>

<div class="anatylic">
    <div class="anatylic-filter">
        <div class="switcher">
            <input type="checkbox" id="analytic-switcher">
            <label for="analytic-switcher">
                <span class="switcher__answer">По месяцам</span>
                <span class="switcher-toggle"></span>
                <span class="switcher__answer">По дням</span>
            </label>
        </div>
    </div>

    <div class="anatylic-table-container">
        <table class="anatylic-table ">
            <thead>
            <tr>
                <th>Дата</th>
                <th>Заказов за день</th>
                <th>Ср. время пролёживания поступившего заказа</th>
                <th>Ср. время приготовления</th>
                <th>Ср. время пролёживания готового заказа</th>
                <th>Среднее количество позиций в заказе</th>
            </tr>
            </thead>
            <tbody>

            <? foreach($arResult['RESUSTAT'] as $index=>$item){ ?>
                <tr>
                <td><?=$item['DATE']?></td>
                <td><?=$item['COL']?><?if($item['COL']>$arResult['RESUSTAT'][$index+1]['COL'] and $index==0){?> <span class="green-arrow">?</span><?}elseif($item['COL']<$arResult['RESUSTAT'][$index+1]['COL'] and $index==0){?><span class="red-arrow">?</span><?}?></td>
                <td><?=$item['TIME1']?> <?if($item['SEC1']>$arResult['RESUSTAT'][$index+1]['SEC1'] and $index==0){?> <span class="red-arrow">?</span><?}elseif($item['SEC1']<$arResult['RESUSTAT'][$index+1]['SEC1'] and $index==0){?><span class="green-arrow">?</span><?}?></td>
                <td><?=$item['TIME2']?> <?if($item['SEC2']>$arResult['RESUSTAT'][$index+1]['SEC2'] and $index==0){?> <span class="red-arrow">?</span><?}elseif($item['SEC2']<$arResult['RESUSTAT'][$index+1]['SEC2'] and $index==0){?><span class="green-arrow">?</span><?}?></td>
                <td><?=$item['TIME3']?> <?if($item['SEC3']>$arResult['RESUSTAT'][$index+1]['SEC3'] and $index==0){?> <span class="red-arrow">?</span><?}elseif($item['SEC3']<$arResult['RESUSTAT'][$index+1]['SEC3'] and $index==0){?><span class="green-arrow">?</span><?}?></td>
                <td><?if($item['TOV'] < 1) { echo 1; } else {echo intval($item['TOV']);}?></td>
                </tr><?}?>
            </tbody>
        </table>
    </div>
    <div class="anatylic-table-container second-container">
        <table class="anatylic-table">
            <thead>
            <tr>
                <th>Дата</th>
                <th>Заказов за месяц</th>
                <th>Ср. время пролёживания поступившего заказа</th>
                <th>Ср. время приготовления</th>
                <th>Ср. время пролёживания готового заказа</th>
                <th>Среднее количество позиций в заказе</th>
            </tr>
            </thead>
            <tbody>

            <? foreach($arResult['RESUTSTATMONTH'] as $index=>$item){ ?>
                <tr>
                <td><?=$item['DATE']?></td>
                <td><?=$item['COL']?><?if($item['COL']>$arResult['RESUTSTATMONTH'][$index+1]['COL'] and $index==0){?> <span class="green-arrow">?</span><?}elseif($item['COL']<$arResult['RESUTSTATMONTH'][$index+1]['COL'] and $index==0){?><span class="red-arrow">?</span><?}?></td>
                <td><?=$item['TIME1']?> <?if($item['SEC1']>$arResult['RESUTSTATMONTH'][$index+1]['SEC1'] and $index==0){?> <span class="red-arrow">?</span><?}elseif($item['SEC1']<$arResult['RESUTSTATMONTH'][$index+1]['SEC1'] and $index==0){?><span class="green-arrow">?</span><?}?></td>
                <td><?=$item['TIME2']?> <?if($item['SEC2']>$arResult['RESUTSTATMONTH'][$index+1]['SEC2'] and $index==0){?> <span class="red-arrow">?</span><?}elseif($item['SEC2']<$arResult['RESUTSTATMONTH'][$index+1]['SEC2'] and $index==0){?><span class="green-arrow">?</span><?}?></td>
                <td><?=$item['TIME3']?> <?if($item['SEC3']>$arResult['RESUTSTATMONTH'][$index+1]['SEC3'] and $index==0){?> <span class="red-arrow">?</span><?}elseif($item['SEC3']<$arResult['RESUTSTATMONTH'][$index+1]['SEC3'] and $index==0){?><span class="green-arrow">?</span><?}?></td>
                <td><?if($item['TOV'] < 1) { echo 1; } else {echo intval($item['TOV']);}?></td>
                </tr><?}?>
            </tbody>
        </table>
    </div>
    <!-- /.anatylic-table-container -->
    <div class="btn-container text-center">
        <a href="#" class="btn-white js-more-table">Показать ещё</a>
        <a href="#" class="btn-white js-btn" data-id="excel">Экспорт в .Excel</a>
    </div>
</div>
<div class="popup" id="excel">
    <form action="/ajax/getStatistics.php" method="post">
        <h2>Экспорт в формат .excel</h2>
        <div class="input-wrapper">
          <span>
            Первый день отчета:
          </span>
            <div class="date">
                <input autocomplete="off" name="dateFrom" class="input" type="text" id="date3">
            </div>
        </div>
        <div class="input-wrapper">
            <span>Последний:</span>
            <div class="date">
                <input autocomplete="off" name="dateTo" class="input" type="text" id="date4">
            </div>
        </div>
        <div class="input-row flex flex--between">
            <input class="type" type="hidden" name='res' value='day'>
            <button class="btn-orange" type="submit">Сохранить</button>
            <a href='' class="btn-black">Отмена</a>
        </div>
    </form>
</div>

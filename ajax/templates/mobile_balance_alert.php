<?function printMobilePlaceBalanceAlert($placeID, $placeBalance) { ?>
<li class="accordion-item button-fill performed">
    <div href="#" class="item-link">
        <div class="item-content">
            <div class="item-title">Имеется задолженность: <?= $placeBalance ?> р.</div>
            <button type="button" class="button button-fill color-red js-balance-replenishment" data-place="<?= $placeID ?>">Оплатить</button>
        </div>
        </div>
    </div>
</li>
<? } ?>
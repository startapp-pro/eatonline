<?function printMobilePlaceBalanceAlert($placeID, $placeBalance) { ?>
<li class="accordion-item button-fill performed">
    <a href="#" class="item-link">
        <div class="item-content" style="background-color: rgba(25, 25, 25, 0.1);">
            <div class="item-inner line">
                <div class="item-title"><b>задолженность: <?= $placeBalance ?> р.</b></div>
                <div class="item-date">
                </div>
            </div>
        </div>
    </a>
    <div class="accordion-item-content order-info">
        <div class="content-block">
            <div class="list-block no-hairlines no-hairlines-between">
                <ul>
                    <li class="item-content">
                        <div class="item-inner">
                            <div class="item-title">
                                <label for="balance">Введите сумму:</label>
                                <input id="balance" class="js-amount" style="max-width: 70px;" type="number" value="<?= $placeBalance ?>" required>
                            </div>
                            <div class="item-after">
                                <button type="button" class="button button-fill color-red js-balance-replenishment" data-place="<?= $placeID ?>">Пополнить</button>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</li>
<? } ?>
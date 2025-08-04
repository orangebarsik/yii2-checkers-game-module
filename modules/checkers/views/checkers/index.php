<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $game app\modules\game\models\CheckersGame */

$this->title = 'Игра в шашки';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="checkers-game">
    <h1><?= Html::encode($this->title) ?></h1>
    
    <?php if ($game->gameOver): ?>
        <div class="alert alert-success">
            Игра окончена! Победитель: <?= $game->winner == $game::WHITE ? 'Белые' : 'Чёрные' ?>
        </div>
        <?= Html::a('Новая игра', ['index', 'new' => 1], ['class' => 'btn btn-primary']) ?>
    <?php else: ?>
        <div class="alert alert-info">
            Текущий ход: <?= $game->currentPlayer == $game::WHITE ? 'Белые' : 'Чёрные' ?>
        </div>
    <?php endif; ?>
    
    <div class="checkers-board">
        <table class="table table-bordered">
            <?php for ($i = 0; $i < $game::BOARD_SIZE; $i++): ?>
                <tr>
                    <?php for ($j = 0; $j < $game::BOARD_SIZE; $j++): ?>
                        <td class="<?= ($i + $j) % 2 == 0 ? 'light' : 'dark' ?>"
                            data-x="<?= $i ?>" data-y="<?= $j ?>">
                            <?php if ($game->board[$i][$j] !== null): ?>
                                <div class="checker <?= $game->board[$i][$j] ?>"></div>
                            <?php endif; ?>
                        </td>
                    <?php endfor; ?>
                </tr>
            <?php endfor; ?>
        </table>
    </div>
</div>

<?php
$js = <<<JS
$(document).ready(function() {
    var selected = null;
    
    $('.dark').click(function() {
        var x = $(this).data('x');
        var y = $(this).data('y');
        
        if (selected === null) {
            // Выбор шашки для хода
            selected = [x, y];
            $(this).addClass('selected');
        } else {
            // Попытка сделать ход
            var fromX = selected[0];
            var fromY = selected[1];
            
            $('.dark').removeClass('selected');
            
            $.post('', {
                from: [fromX, fromY],
                to: [x, y]
            }, function() {
                location.reload();
            });
            
            selected = null;
        }
    });
});
JS;

$this->registerJs($js);
?>

<style>
.checkers-board {
    margin: 20px auto;
    max-width: 600px;
}

.checkers-board td {
    width: 60px;
    height: 60px;
    text-align: center;
    padding: 0;
}

.checkers-board .light {
    background-color: #f0d9b5;
}

.checkers-board .dark {
    background-color: #b58863;
    cursor: pointer;
}

.checkers-board .dark.selected {
    background-color: #8fbc8f;
}

.checker {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    margin: 5px auto;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.5);
}

.checker.white {
    background-color: #fff;
    border: 1px solid #ccc;
}

.checker.black {
    background-color: #000;
    border: 1px solid #333;
}
</style>
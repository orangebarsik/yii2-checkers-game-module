<?php

namespace app\modules\checkers\controllers;

use Yii;
use yii\web\Controller;
use app\modules\checkers\models\CheckersGame;

class CheckersController extends Controller
{
    public function actionIndex()
    {
        $session = Yii::$app->session;
        
        // Инициализация игры в сессии
        if (!$session->has('checkersGame')) {
            $game = new CheckersGame();
            $session->set('checkersGame', $game);
        } else {
            $game = $session->get('checkersGame');
        }
        
        // Обработка хода
        if (Yii::$app->request->isPost) {
            $from = Yii::$app->request->post('from');
            $to = Yii::$app->request->post('to');
            
            if ($game->move($from, $to)) {
                $session->set('checkersGame', $game);
            }
        }
        
        // Новая игра
        if (Yii::$app->request->get('new')) {
            $game = new CheckersGame();
            $session->set('checkersGame', $game);
        }
        
        return $this->render('index', [
            'game' => $game,
        ]);
    }
}
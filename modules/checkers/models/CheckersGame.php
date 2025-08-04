<?php

namespace app\modules\checkers\models;

use yii\base\Model;

class CheckersGame extends Model
{
    const BOARD_SIZE = 8;
    const WHITE = 'white';
    const BLACK = 'black';
    
    public $board;
    public $currentPlayer;
    public $gameOver = false;
    public $winner = null;
    
    public function init()
    {
        parent::init();
        $this->initializeBoard();
        $this->currentPlayer = self::WHITE;
    }
    
    private function initializeBoard()
    {
        $this->board = [];
        for ($i = 0; $i < self::BOARD_SIZE; $i++) {
            for ($j = 0; $j < self::BOARD_SIZE; $j++) {
                $this->board[$i][$j] = null;
                
                // Расставляем белые шашки
                if ($i < 3 && ($i + $j) % 2 == 1) {
                    $this->board[$i][$j] = self::WHITE;
                }
                
                // Расставляем чёрные шашки
                if ($i > 4 && ($i + $j) % 2 == 1) {
                    $this->board[$i][$j] = self::BLACK;
                }
            }
        }
    }
    
    public function move($from, $to)
    {
        list($fromX, $fromY) = $from;
        list($toX, $toY) = $to;
        
        // Проверка валидности хода
        if (!$this->validateMove($from, $to)) {
            return false;
        }
        
        // Выполнение хода
        $this->board[$toX][$toY] = $this->board[$fromX][$fromY];
        $this->board[$fromX][$fromY] = null;
        
        // Если был взят шашка противника
        if (abs($toX - $fromX) == 2) {
            $jumpedX = ($fromX + $toX) / 2;
            $jumpedY = ($fromY + $toY) / 2;
            $this->board[$jumpedX][$jumpedY] = null;
        }
        
        // Проверка на победу
        $this->checkGameOver();
        
        // Смена игрока
        $this->currentPlayer = ($this->currentPlayer == self::WHITE) ? self::BLACK : self::WHITE;
        
        return true;
    }
    
    private function validateMove($from, $to)
    {
        list($fromX, $fromY) = $from;
        list($toX, $toY) = $to;
        
        // Проверка, что начальная позиция содержит шашку текущего игрока
        if ($this->board[$fromX][$fromY] != $this->currentPlayer) {
            return false;
        }
        
        // Проверка, что конечная позиция свободна
        if ($this->board[$toX][$toY] !== null) {
            return false;
        }
        
        // Проверка, что ход по диагонали
        if (abs($toX - $fromX) != abs($toY - $fromY)) {
            return false;
        }
        
        // Проверка направления хода (для обычных шашек)
        if ($this->currentPlayer == self::WHITE && $toX < $fromX) {
            return false;
        }
        if ($this->currentPlayer == self::BLACK && $toX > $fromX) {
            return false;
        }
        
        // Проверка длины хода
        $distance = abs($toX - $fromX);
        if ($distance != 1 && $distance != 2) {
            return false;
        }
        
        // Если ход на 2 клетки, проверяем, что между ними шашка противника
        if ($distance == 2) {
            $jumpedX = ($fromX + $toX) / 2;
            $jumpedY = ($fromY + $toY) / 2;
            $jumpedPiece = $this->board[$jumpedX][$jumpedY];
            
            if ($jumpedPiece == null || $jumpedPiece == $this->currentPlayer) {
                return false;
            }
        }
        
        return true;
    }
    
    private function checkGameOver()
    {
        $whiteExists = false;
        $blackExists = false;
        
        foreach ($this->board as $row) {
            foreach ($row as $cell) {
                if ($cell == self::WHITE) $whiteExists = true;
                if ($cell == self::BLACK) $blackExists = true;
            }
        }
        
        if (!$whiteExists) {
            $this->gameOver = true;
            $this->winner = self::BLACK;
        }
        
        if (!$blackExists) {
            $this->gameOver = true;
            $this->winner = self::WHITE;
        }
    }
}
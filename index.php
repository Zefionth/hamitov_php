<?php
require __DIR__ . '/vendor/autoload.php';

use App\MagicClass;

$obj = new MagicClass;                   // __construct
$obj->someMethod();                      // __call
MagicClass::staticMethod();              // __callStatic
$value = $obj->prop;                     // __get
$obj->prop = 42;                         // __set
isset($obj->prop);                       // __isset
unset($obj->prop);                       // __unset
$obj();                                  // __invoke
$str = (string)$obj;                     // __toString
$clone = clone $obj;                     // __clone
var_dump($obj);                          // __debugInfo
$ser = serialize($obj);                  // __sleep
$unser = unserialize($ser);              // __wakeup

echo "<hr>";

use App\Point;
use App\Vector;

// точка T1
$t1 = new Point(2, 3);

// вектор V1
$v1 = new Vector(4, -1);

// нулевой вектор V2
$v2 = new Vector(0, 0);

// вектор V3 перпендикулярный V1
$v3 = new Vector(1, 4);

// вывод длины каждого
echo "Длина вектора V1 ".$v1->length()."<br>";
echo "Длина вектора V2 ".$v2->length()."<br>";
echo "Длина вектора V3 ".$v3->length()."<br>";

// проверка перпендикулярности
echo "V3 и V1 перпендикулярны: ".($v3->isPerpendicularTo($v1) ? "Да" : "Нет")."<br>";

// перенос точки T1 на вектор V1
$t1->move($v1->x, $v1->y);
echo "Точка T1 после переноса: ({$t1->x}, {$t1->y})<br>";

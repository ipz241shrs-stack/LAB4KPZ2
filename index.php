<?php
header('Content-Type: text/plain; charset=utf-8');

require_once 'LightTextNode.php';
require_once 'LightElementNode.php';
require_once 'CustomEventListener.php';
$table = new LightElementNode('table', 'block', false, ['table', 'table-striped']);
$thead = new LightElementNode('thead');
$trHead = new LightElementNode('tr');

$th1 = new LightElementNode('th', 'inline');
$th1->addChild(new LightTextNode('ID'));
$th2 = new LightElementNode('th', 'inline');
$th2->addChild(new LightTextNode('Назва товару'));

$trHead->addChild($th1);
$trHead->addChild($th2);
$thead->addChild($trHead);

$tbody = new LightElementNode('tbody');
$trBody = new LightElementNode('tr');

$td1 = new LightElementNode('td', 'inline');
$td1->addChild(new LightTextNode('1'));
$td2 = new LightElementNode('td', 'inline');
$td2->addChild(new LightTextNode('Ноутбук'));

$img = new LightElementNode('img', 'inline', true, ['product-thumb']);

$trBody->addChild($td1);
$trBody->addChild($td2);
$trBody->addChild($img);
$tbody->addChild($trBody);

$table->addChild($thead);
$table->addChild($tbody);

$clickLogger = new CustomEventListener('Аналітика Кліків');
$hoverLogger = new CustomEventListener('UI Ефекти');

$table->addEventListener('click', $clickLogger);
$trBody->addEventListener('click', $clickLogger);
$img->addEventListener('mouseover', $hoverLogger);
$img->addEventListener('click', $clickLogger);


echo "=== ВАРІАНТ ВИВЕДЕННЯ HTML СТОРІНКИ ===\n";
echo "Кількість дочірніх елементів у таблиці: " . $table->getChildrenCount() . "\n\n";
echo "--- innerHTML таблиці ---\n" . $table->renderInnerHTML() . "\n\n";
echo "--- outerHTML всієї таблиці ---\n" . $table->renderOuterHTML() . "\n\n";

echo "=== ІМІТАЦІЯ СУБ'ЄКТИВНИХ ПОДІЙ (ОБСЕРВЕР) ===\n\n";

echo "Користувач навів мишку на картинку:\n";
$img->triggerEvent('mouseover');

echo "\nКористувач клікнув по картинці:\n";
$img->triggerEvent('click');

echo "\nКористувач клікнув по всьому рядку таблиці:\n";
$trBody->triggerEvent('click');
<?php

require_once 'EventListenerInterface.php';

class CustomEventListener implements EventListenerInterface {
    private string $name;

    public function __construct(string $name) {
        $this->name = $name;
    }

    public function update(string $eventType, LightElementNode $element): void {
        echo "[Подія: '{$eventType}'] Оповіщено слухача '{$this->name}' на тегу <{$element->getTagName()}>\n";
    }
}
<?php

interface EventListenerInterface {
    public function update(string $eventType, LightElementNode $element): void;
}
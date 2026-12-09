<?php

if (!class_exists('DOMNode')) {
    class DOMNode {
        public $childNodes = [];
        public function __construct() {
            $text = new DOMText();
            $text->nodeValue = '';
            $this->childNodes = [$text];
        }
        public $nodeType = 1;
        public $nodeName = 'body';
        public $nodeValue = '';
        public $textContent = '';
        public $previousSibling = null;
        public $nextSibling = null;
        public $parentNode = null;
        public $attributes = [];
        public function hasChildNodes() { return true; }
    }
}
if (!class_exists('DOMText')) {
    class DOMText extends DOMNode {
        public function __construct() {
            $this->childNodes = [];
        }
        public $nodeType = 3;
        public $nodeName = '#text';
    }
}
if (!class_exists('DOMComment')) {
    class DOMComment extends DOMNode {
        public function __construct() {
            $this->childNodes = [];
        }
        public $nodeType = 8;
        public $nodeName = '#comment';
    }
}
if (!class_exists('DOMElement')) {
    class DOMElement extends DOMNode {
        public function getAttribute($name) { return ''; }
    }
}
if (!class_exists('DOMDocument')) {
    class DOMDocument {
        public $documentElement;
        public function loadHTML($source, $options = 0) {}
        public function getElementsByTagName($name) {
            return new class ($name) {
                private $name;
                public function __construct($name) { $this->name = $name; }
                public function item($index) {
                    $node = new DOMElement();
                    $node->nodeName = $this->name;
                    return $node;
                }
            };
        }
    }
}
if (!class_exists('DOMNodeList')) {
    class DOMNodeList implements IteratorAggregate {
        private $items = [];
        public function __construct(array $items = []) { $this->items = $items; }
        #[\ReturnTypeWillChange]
        public function getIterator() { return new ArrayIterator($this->items); }
        public function item($index) { return $this->items[$index] ?? null; }
    }
}

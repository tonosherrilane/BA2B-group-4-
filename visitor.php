```php
<?php

// Visitor Interface
interface Visitor {
    public function visitBook(Book $book);
    public function visitDVD(DVD $dvd);
}

// Element Interface
interface Item {
    public function accept(Visitor $visitor);
}

// Concrete Elements
class Book implements Item {
    public $price;
    public $isbn;

    public function __construct($price, $isbn) {
        $this->price = $price;
        $this->isbn = $isbn;
    }

    public function accept(Visitor $visitor) {
        $visitor->visitBook($this);
    }
}

class DVD implements Item {
    public $price;
    public $title;

    public function __construct($price, $title) {
        $this->price = $price;
        $this->title = $title;
    }

    public function accept(Visitor $visitor) {
        $visitor->visitDVD($this);
    }
}

// Concrete Visitor
class PriceVisitor implements Visitor {

    public function visitBook(Book $book) {
        echo "Book ISBN {$book->isbn} costs {$book->price}\n";
    }

    public function visitDVD(DVD $dvd) {
        echo "DVD '{$dvd->title}' costs {$dvd->price}\n";
    }
}

// Client code
$items = [
    new Book(20, "ISBN-1234"),
    new DVD(15, "Design Patterns Movie")
];

$visitor = new PriceVisitor();

foreach ($items as $item) {
    $item->accept($visitor);
}
```

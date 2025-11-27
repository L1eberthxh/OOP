<?php

class Book
{
    
    private string $title;
    private string $author;
    private int $pages;
    private int $currentPage;

    
    public function __construct(string $title, string $author, int $pages)
    {
        $this->title = $title;
        $this->author = $author;
        $this->pages = $pages;
        $this->currentPage = 0; 
    }

    public function read(int $pages): void
    {
        $this->currentPage += $pages;

        if ($this->currentPage > $this->pages) {
            $this->currentPage = $this->pages;
        }
    }
    public function getProgress(): string
    {
        if ($this->pages == 0) {
            return "0%";
        }

        $percent = ($this->currentPage / $this->pages) * 100;
        return round($percent) . "%";
    }

    public function getInfo(): string
    {
        return "'{$this->title}' — {$this->author}, {$this->pages} страниц";
    }
}

$book = new Book("Война и мир", "Л. Толстой", 1000);
echo $book->getInfo(); 


echo "\n";

$book->read(250);
echo $book->getProgress(); 

?>
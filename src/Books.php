<?php
namespace LibrarySystem;

class Books
{
    private $id;       
    private $title;     
    private $author; 
    private $year; 
    private $isBorrowed;

    public function __construct($id, $title, $author, $year)
    {
        $this->id = $id;
        $this->title = $title;
        $this->author = $author;
        $this->year = $year;
        $this->isBorrowed = false;
    }


    public function getId()
    {
        return $this->id;
    }

    public function getTitle()
    {
        return $this->title;
    }

    public function getAuthor()
    {
        return $this->author;
    }

    public function getYear()
    {
        return $this->year;
    }

    public function isBorrowed()
    {
        return $this->isBorrowed;
    }

// ===========================
    public function setTitle($title)
    {
        $this->title = $title;
    }

    public function setAuthor($author)
    {
        $this->author = $author;
    }

    public function setYear($year)
    {
        $this->year = $year;
    }

    // إدارة الاستعارة
    public function borrow()
    {
        $this->isBorrowed = true;
    }

    public function returnBook()
    {
        $this->isBorrowed = false;
    }

    public function getInfo()
    {
        $status = $this->isBorrowed ? "مستعار" : "متاح";
        return "ID: {$this->id}, اسم: {$this->title}, مؤلف: {$this->author}, سنة: {$this->year}, الحالة: {$status}";
    
        // echo "ID: {$this->id}, اسم: {$this->title}, مؤلف: {$this->author}, سنة: {$this->year}, الحالة: {$status}";
    }
}
// $b = new Books("name","eee","eeee","eeeeeeeee");
// echo $b->getInfo();
?>

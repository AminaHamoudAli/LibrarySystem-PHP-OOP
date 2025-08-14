<?php
namespace LibrarySystem;

class Library {
    private $books = array();
    private $users = array();

    public function addBook($book) {
        $this->books[] = $book;
        echo "تمت إضافة الكتاب: " . $book->getTitle() . "<br>";
    }

    public function removeBook($book) {
        foreach ($this->books as $key => $b) {
            if ($b === $book) {
                unset($this->books[$key]);
                echo "تمت إزالة الكتاب: " . $book->getTitle();
                return;
            }
        }
        echo "الكتاب غير موجود!<br>";
    }

    public function searchBook($keyword) {
        $result = array();
        foreach ($this->books as $b) {
            if (stripos($b->getTitle(), $keyword) !== false || stripos($b->getAuthor(), $keyword) !== false) {
                $result[] = $b;
            }
        }
        return $result;
    }

    public function addUser($user) {
        $this->users[] = $user;
        echo "تمت إضافة المستخدم: " . $user->getName() . "<br>";
    }

    public function getBooks() {
        return $this->books;
    }
}
?>

<?php
// namespace LibrarySystem;

// class Librarys  {
//     private $books = [];
//     private $users = [];

//     public function addBook(Book $book) {
//         $this->books[] = $book;
//     }

//     public function addUser(User $user) {
//         $this->users[] = $user;
//     }

//     public function getBooks() { return $this->books; }
//     public function getUsers() { return $this->users; }

//     public function borrowBook(User $user, Book $book) {
//         $book->borrow();
//     }
// }



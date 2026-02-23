<?php

class User {
    // Properties are attributes that belong to a class
    public $name;
    public $email;
    public $password;


// A constructor is a method that runs when an object is created
// Magic Methods with two _
    public function __construct($name, $email, $password) {
    $this->name = $name;
    $this->email = $email;
    $this->password = $password;
}


    // Method is a function that belongs to a class
    function set_name($name) {
    // $this means this current object
    $this->name = $name;
}
    function get_name() {
    return $this->name;
}



}

// Instantiate a user object
$user1 = new User('Brad', 'brad@gmail.com', '34344');
$user1->set_name('Brad');


var_dump($user1);
echo $user1->get_name();

echo $user1->email;
echo $user1->name;

class Employee extends User {
    public $title; 
    public function __construct($name, $email, $password, $title)
    {
        parent::__construct($name, $email, $password);
        $this->title = $title;
    }

    public function get_title() {
        return $this->title;
    }
}

$employee1 = new Employee('Sara', 'sara@gmail.com', '43434', 'Manager');

    echo $employee1->get_title();

?>
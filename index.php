<?php

class Fruit {
    public $name;
    public $color;

    function set_details($name, $color){
        $this->name = $name;
        $this->color = $color;
    }

    function get_details(){
        echo "Name: " .$this->name . " color: " . $this->color;
    }
};

$apple = new Fruit();
$apple->set_details('Apple', 'Red');
$apple->get_details();


class Car {

function __construct(
    public string $type,
    public string $speed
){}

function detail(){
  echo "</br> Name: " .$this->type . " speed: " . $this->speed;
}

}

$truck = new Car("Truck", "300");
$truck->detail();



?>
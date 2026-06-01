<?php
class Animal
{
    public $name;
    public $age;
    public $color;

    function __construct($name, $age, $color)
    {
        $this->name = $name;
        $this->age = $age;
        $this->color = $color;
    }
    // 如果沒有給存取修飾詞預設一律就是 public

    //總共有

    public function getInfo()
    {
        return "Name: " . $this->name . ", Age: " . $this->age . ", Color: " . $this->color;
    }

    function running()
    {
        return $this->name . " is running.";
    }

    function speeding()
    {
        return $this->name . " is speeding";
    }

    function get_name()
    {
        return $this->name;
    }

    function set_name($name)
    {
        $this->name = $name;
    }



}

class dog Axtends Animal{
    
}


$cat = new Animal("吉伊卡哇", 5, "藍色");

echo $cat->getInfo();

echo "<br>";

echo $cat->running();

echo "<br>";

echo "這隻" . $cat->name . "的顏色是：" . $cat->color;

echo "<br>";

$cat->set_name("乳酸菌超人");

echo $cat->get_name();
